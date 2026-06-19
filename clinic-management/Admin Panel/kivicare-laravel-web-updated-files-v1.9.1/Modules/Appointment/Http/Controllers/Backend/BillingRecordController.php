<?php

namespace Modules\Appointment\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\CustomField\Models\CustomField;
use Modules\CustomField\Models\CustomFieldGroup;
use Yajra\DataTables\DataTables;
use Modules\Appointment\Models\BillingRecord;
use Modules\Appointment\Models\PatientEncounter;
use Modules\Appointment\Models\AppointmentTransaction;
use Modules\Appointment\Models\Appointment;
use Carbon\Carbon;
use Modules\Clinic\Models\ClinicsService;
use Modules\Commission\Models\CommissionEarning;
use Modules\Appointment\Trait\AppointmentTrait;
use App\Models\Setting;
use Modules\Appointment\Models\BillingItem;
use Modules\Appointment\Trait\BillingRecordTrait;
use Modules\Appointment\Transformers\BillingItemResource;
use Modules\Clinic\Http\Controllers\ClinicsServiceController;
use App\Models\User;
use Modules\Tip\Models\TipEarning;
use Modules\Clinic\Models\Clinics;
use Modules\Appointment\Models\EncounterPrescriptionBillingDetail;
use Modules\Appointment\Models\EncounterPrescription;
use Modules\Clinic\Models\Receptionist;

use Modules\Bed\Models\BedMaster;
use Modules\Bed\Models\BedType;
use Modules\Commission\Services\CommissionCalculationService;

class BillingRecordController extends Controller
{
    use AppointmentTrait;
    use BillingRecordTrait;
    protected string $exportClass = '\App\Exports\BillingExport';
    public function __construct()
    {
        // Page Title
        $this->module_title = 'appointment.billing_record';
        // module name
        $this->module_name = 'billing-record';

        // module icon
        $this->module_icon = 'fa-solid fa-clipboard-list';

        view()->share([
            'module_title' => $this->module_title,
            'module_icon' => $this->module_icon,
            'module_name' => $this->module_name,
        ]);
    }

    /**
     * Calculate amounts for a single billing item.
     *
     * Returns:
     * - discount_amount  → item level discount on base price
     * - net_amount       → base price after item discount (without inclusive tax)
     * - inclusive_tax    → inclusive tax on discounted price (for all quantities)
     *
     * The same logic is reused in all billing calculations so behaviour stays consistent.
     *
     * @param  \Modules\Appointment\Models\BillingItem  $item
     * @return array{discount_amount: float, net_amount: float, inclusive_tax: float}
     */
    private function calculateItemAmounts($item): array
    {
        return \Modules\Appointment\Services\BillingCalculationService::calculateItemAmounts($item);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = [
            'payment_status' => $request->payment_status,
        ];

        $module_action = 'List';
        $columns = CustomFieldGroup::columnJsonValues(new BillingRecord());
        $customefield = CustomField::exportCustomFields(new BillingRecord());
        $service = ClinicsService::SetRole(auth()->user())->with('sub_category', 'doctor_service', 'ClinicServiceMapping', 'systemservice')->where('status', 1)->get();

        $export_import = true;
        $export_columns = [
            [
                'value' => 'encounter_id',
                'text' => __('appointment.lbl_encounter_id'),
            ],
            [
                'value' => 'user_id',
                'text' => __('appointment.lbl_patient_name'),
            ],
            [
                'value' => 'clinic_id',
                'text' => __('appointment.lbl_clinic'),
            ],
            [
                'value' => 'doctor_id',
                'text' => __('appointment.lbl_doctor'),
            ],
            [
                'value' => 'service_id',
                'text' => __('appointment.lbl_service'),
            ],
            [
                'value' => 'total_amount',
                'text' => __('appointment.lbl_total_amount'),
            ],
            [
                'value' => 'date',
                'text' => __('appointment.lbl_date'),
            ],
            [
                'value' => 'payment_status',
                'text' => __('appointment.lbl_payment_status'),
            ],

        ];
        $export_url = route('backend.billing-record.export');

        return view('appointment::backend.billing_record.index_datatable', compact('service', 'module_action', 'filter', 'columns', 'customefield', 'export_import', 'export_columns', 'export_url'));
    }

    public function bulk_action(Request $request)
    {
        $ids = explode(',', $request->rowIds);

        $actionType = $request->action_type;

        $message = __('messages.bulk_update');

        switch ($actionType) {
            case 'change-status':
                $clinic = BillingRecord::whereIn('id', $ids)->update(['status' => $request->status]);
                $message = __('clinic.clinic_status');
                break;

            case 'delete':
                if (env('IS_DEMO')) {
                    return response()->json(['message' => __('messages.permission_denied'), 'status' => false], 200);
                }
                BillingRecord::whereIn('id', $ids)->delete();
                $message = __('clinic.clinic_delete');
                break;

            default:
                return response()->json(['status' => false, 'message' => __('service_providers.invalid_action')]);
        }

        return response()->json(['status' => true, 'message' => $message]);
    }
    public function index_data(Datatables $datatable, Request $request)
    {
        $query = BillingRecord::SetRole(auth()->user());

        $filter = $request->filter;

        if (isset($filter)) {
            if (isset($filter['column_status'])) {
                $query->where('payment_status', $filter['column_status']);
            }
        }


        if (isset($filter)) {
            if (isset($filter['doctor_name']) && $filter['doctor_name'] !== '') {
                $query->where('doctor_id', $filter['doctor_name']);
            }
            if (isset($filter['patient_name']) && $filter['patient_name'] !== '') {
                $query->where("user_id", $filter['patient_name']);
            }
            if (isset($filter['clinic_name']) && $filter['clinic_name'] !== '') {
                $query->where("clinic_id", $filter['clinic_name']);
            }
            if (isset($filter['service_name']) && $filter['service_name'] !== '') {
                $query->where('service_id', $filter['service_name']);
            }


            if (!empty($filter['date_start']) && !empty($filter['date_end'])) {
                $query->whereBetween('date', [$filter['date_start'], $filter['date_end']]);
            } elseif (!empty($filter['date_start'])) {
                $query->whereDate('date', '>=', $filter['date_start']);
            } elseif (!empty($filter['date_end'])) {
                $query->whereDate('date', '<=', $filter['date_end']);
            }
        }

        $datatable = $datatable->eloquent($query)
            ->addColumn('check', function ($data) {
                return '<input type="checkbox" class="form-check-input select-table-row"  id="datatable-row-' . $data->id . '"  name="datatable_ids[]" value="' . $data->id . '" onclick="dataTableRowCheck(' . $data->id . ')">';
            })
            ->addColumn('action', function ($data) {
                return view('appointment::backend.billing_record.action_column', compact('data'));
            })

            ->editColumn('clinic_id', function ($data) {
                return view('appointment::backend.patient_encounter.clinic_id', compact('data'));
            })

            ->editColumn('user_id', function ($data) {
                return view('appointment::backend.clinic_appointment.user_id', compact('data'));
            })

            ->editColumn('date', function ($data) {
                return $data->date ? convertDate($data->date, 'date') : '--';
            })

            ->editColumn('doctor_id', function ($data) {
                return view('appointment::backend.clinic_appointment.doctor_id', compact('data'));
            })

            ->editColumn('payment_status', function ($data) {
                return view('appointment::backend.billing_record.verify_action', compact('data'));
            })

            ->editColumn('service_id', function ($data) {
                if ($data->clinicservice) {
                    return optional($data->clinicservice)->name;
                } else {
                    return '-';
                }
            })

            ->editColumn('total_amount', function ($data) {
                if ($data->final_total_amount) {
                    return '<span>' . \Currency::format($data->final_total_amount) . '</span>';
                } else {
                    return '<span>' . \Currency::format($data->total_amount) . '</span>';
                }
            })

            ->filterColumn('doctor_id', function ($query, $keyword) {
                if (!empty($keyword)) {
                    $query->whereHas('doctor', function ($query) use ($keyword) {
                        $query->where('first_name', 'like', '%' . $keyword . '%')
                            ->orWhere('last_name', 'like', '%' . $keyword . '%')
                            ->orWhere('email', 'like', '%' . $keyword . '%');
                    });
                }
            })

            ->filterColumn('user_id', function ($query, $keyword) {
                if (!empty($keyword)) {
                    $query->whereHas('user', function ($query) use ($keyword) {
                        $query->where('first_name', 'like', '%' . $keyword . '%')
                            ->orWhere('last_name', 'like', '%' . $keyword . '%')
                            ->orWhere('email', 'like', '%' . $keyword . '%');
                    });
                }
            })

            ->filterColumn('clinic_id', function ($query, $keyword) {
                if (!empty($keyword)) {
                    $query->whereHas('clinic', function ($query) use ($keyword) {
                        $query->where('name', 'like', '%' . $keyword . '%')
                            ->orWhere('email', 'like', '%' . $keyword . '%');
                    });
                }
            })
            ->filterColumn('service_id', function ($query, $keyword) {
                if (!empty($keyword)) {
                    $query->whereHas('clinicservice', function ($query) use ($keyword) {
                        $query->where('name', 'like', '%' . $keyword . '%');
                    });
                }
            })

            ->editColumn('updated_at', function ($data) {
                $module_name = $this->module_name;

                $diff = Carbon::now()->diffInHours($data->updated_at);

                if ($diff < 25) {
                    return $data->updated_at->diffForHumans();
                } else {
                    return $data->updated_at->isoFormat('llll');
                }
            })
            ->orderColumns(['id'], '-:column $1');

        // Custom Fields For export
        $customFieldColumns = CustomField::customFieldData($datatable, BillingRecord::CUSTOM_FIELD_MODEL, null);

        return $datatable->rawColumns(array_merge(['action', 'payment_status', 'check', 'total_amount'], $customFieldColumns))
            ->toJson();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('appointment::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('appointment::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = BillingRecord::where('id', $id)->first();

        return response()->json(['data' => $data, 'status' => true]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function saveBillingDetails(Request $request)
    {

        $data = $request->all();

        $encounter_details = PatientEncounter::where('id', $data['encounter_id'])->with('appointment', 'billingrecord')->first();

        // Check if encounter exists
        if (!$encounter_details) {
            return response()->json([
                'status' => false,
                'message' => 'Encounter not found.',
            ], 404);
        }

        $service_price_data = $data['service_details']['service_price_data'] ?? null;

        $tax_data = isset($data['service_details']['tax_data']) ? json_encode($data['service_details']['tax_data'], true) : null;

        $date = isset($data['date']) ? date('Y-m-d', strtotime($data['date'])) : (isset($encounter_details['encounter_date']) ? date('Y-m-d', strtotime($encounter_details['encounter_date'])) : null);

        $service_id = $data['service_details']['id'] ?? null;

        $billingData = optional($encounter_details->billingrecord)->billingItem ?? collect();

        $pharmaId = $request->pharma_id
            ?? $request->pharma
            ?? ($data['pharma_id'] ?? null)
            ?? ($data['pharma'] ?? null)
            ?? data_get($data, 'service_details.pharma_id')
            ?? optional($encounter_details)->pharma_id
            ?? optional($encounter_details->billingrecord)->pharma_id;

        \Log::info('saveBillingDetails - Pharma ID', [
            'encounter_id' => $data['encounter_id'],
            'pharma_id' => $pharmaId,
        ]);

        if ($request->is('api/*')) {
            $service_id = $request->input('service_id');
            if ($request->service_id == null) {
                $billingData = optional($encounter_details->billingrecord)->billingItem ?? collect();
                $service_id = optional($billingData->first())->item_id;
            }

            $data['service_details'] = ClinicsService::where('id', $service_id)->first();

            $newRequest = new Request([
                'service_id' => $service_id,
                'encounter_id' => $request->input('encounter_id')
            ]);

            // Set final_discount: enable if discount values are provided, or use the enabled flag
            $finalDiscountValue = $request->final_discount_value ?? $data['final_discount_value'] ?? 0;
            $finalDiscountType = $request->final_discount_type ?? $data['final_discount_type'] ?? null;
            
            // Auto-enable discount if values are provided, otherwise use the enabled flag
            if ($finalDiscountValue > 0 && $finalDiscountType) {
                $data['final_discount'] = 1;
                $data['final_discount_value'] = $finalDiscountValue;
                $data['final_discount_type'] = $finalDiscountType;
            } else {
                $data['final_discount'] = $data['final_discount_enabled'] ?? $request->final_discount_enabled ?? 0;
                $data['final_discount_value'] = $finalDiscountValue;
                $data['final_discount_type'] = $finalDiscountType;
            }

            $serviceController = new ClinicsServiceController();
            $serviceDetailsResponse = $serviceController->ServiceDetails($newRequest);

            $serviceDetailsData = $serviceDetailsResponse->getData();

            $serviceDetails = $serviceDetailsData->data ?? [];

            $service_id = $serviceDetails->id;
            $service_price_data = (array) $serviceDetails->service_price_data;

            $taxData = $serviceDetails->tax_data ?? null;

            $billingData = optional($encounter_details->billingrecord)->billingItem ?? collect();
            
            // Calculate service amount from billing items (includes item-level discounts)
            // Always use billing items when available to ensure item discounts are included
            if ($billingData->isNotEmpty()) {
                // Calculate from billing items using BillingCalculationService to ensure proper discount handling
                $billingItemsArray = $billingData->toArray();
                $encounterDiscount = [
                    'type' => $data['final_discount_type'] ?? 'percentage',
                    'value' => $data['final_discount_value'] ?? 0,
                    'status' => ($data['final_discount'] ?? 0) == 1 ? 1 : 0,
                ];
                
                $totals = \Modules\Appointment\Services\BillingCalculationService::calculateEncounterTotals(
                    $billingItemsArray,
                    $encounterDiscount,
                    $taxData,
                    0 // Bed charges will be added separately
                );
                
                // Service amount after all discounts (item-level + encounter-level)
                $total_amount = $totals['service_total_after_encounter_discount'];
                // Use exclusive tax already calculated by BillingCalculationService
                $data['final_tax_amount'] = $totals['exclusive_tax_total'];
            } else {
                // No billing items - use service price data
                if (!empty($service_price_data['service_amount'])) {
                    $total_amount = $service_price_data['service_amount']; 
                } else {
                    $total_amount = 0;
                }
                
                // Apply encounter discount if enabled
                if ($data['final_discount'] == 1 && $data['final_discount_value'] > 0) {
                    $discount = 0;
                    if ($data['final_discount_type'] == 'fixed') {
                        $discount = $data['final_discount_value'];
                    } else {
                        $discount = $total_amount * $data['final_discount_value'] / 100;
                    }
                    $total_amount = $total_amount - $discount;
                }
                
                // Calculate tax on amount after discount
                $taxDetails = getBookingTaxamount($total_amount, $taxData);
                
                // Only add EXCLUSIVE taxes to the final amount (Inclusive taxes are already in total_amount)
                $exclusiveTaxAmount = 0;
                if (isset($taxDetails['tax_details']) && is_array($taxDetails['tax_details'])) {
                    foreach ($taxDetails['tax_details'] as $taxDetail) {
                        $scope = $taxDetail['tax_scope'] ?? 'exclusive';
                        // Check standard scope names
                        if ($scope === 'exclusive') {
                            $exclusiveTaxAmount += $taxDetail['tax_amount'];
                        }
                    }
                }
                
                $data['final_tax_amount'] = $exclusiveTaxAmount;
            }

            // Final Total = (Service Subtotal + Exclusive Tax) + Bed Charges
            $bedCharges = $data['bed_charges'] ?? 0;
            $data['final_total_amount'] = $total_amount + $data['final_tax_amount'] + $bedCharges;
            
            // Normalize and store tax_data configuration for future reference
            $tax_data = json_encode($this->normalizeTaxDataForStorage($taxData));
        }

        if ($pharmaId) {
            $encounter_details->update(['pharma_id' => $pharmaId]);
            $data['pharma_id'] = $pharmaId;
            $pharmaUser = User::find($pharmaId);
            $data['pharma_name'] = $pharmaUser
                ? trim(($pharmaUser->first_name ?? '') . ' ' . ($pharmaUser->last_name ?? ''))
                : null;
        } else {
            $existingPharmaId = $encounter_details->pharma_id ?? optional($encounter_details->billingrecord)->pharma_id;
            if ($existingPharmaId) {
                $data['pharma_id'] = $existingPharmaId;
            }
        }

        $biling_details = [
            'encounter_id' => $data['encounter_id'],
            'user_id' => $data['user_id'],
            'clinic_id' => $encounter_details['clinic_id'],
            'doctor_id' => $encounter_details['doctor_id'],
            'service_id' => $service_id ?? null,
            'total_amount' => $service_price_data['total_amount'] ?? 0,
            'service_amount' => $service_price_data['service_amount'] ?? 0,
            'discount_amount' => $service_price_data['discount_amount'] ?? 0,
            'discount_type' => $service_price_data['discount_type'] ?? null,
            'discount_value' => $service_price_data['discount_value'] ?? null,
            'tax_data' => $tax_data,
            'date' => $date,
            'payment_status' => $data['payment_status'],
            'final_discount' => $data['final_discount'] ?? 0,
            'final_discount_value' => $data['final_discount_value'] ?? null,
            'final_discount_type' => $data['final_discount_type'] ?? null,
            'final_tax_amount' => $data['final_tax_amount'] ?? 0,
            'final_total_amount' => $data['final_total_amount'] ?? 0,
            'bed_charges' => $data['bed_charges'] ?? 0,
            'pharma_id' => $pharmaId,
        ];

        $billing_data = BillingRecord::updateOrCreate(
            ['encounter_id' => $data['encounter_id']],
            $biling_details
        );
        $billing_record = $billing_data->where('id', $billing_data->id)->with('clinicservice', 'patientencounter')->first();
        if ($billing_record && !empty($billing_record['service_id'])) {
            $billing_item = $this->generateBillingItem($billing_record);
        }

        if ($encounter_details['appointment_id'] !== null && $data['payment_status'] == 1) {
            $finalTotalAmount = $data['final_total_amount'] ?? 0;
            $paymentStatus = $data['payment_status'];
            
            // Calculate service amount (excluding bed charges AND exclusive taxes) for commission calculations
            // Commission should only be on the Service Revenue (Service + Inc Tax - Discount)
            $bedCharges = $data['bed_charges'] ?? 0;
            $exclusiveTax = $data['final_tax_amount'] ?? 0;
            $serviceAmount = $finalTotalAmount - $bedCharges - $exclusiveTax;

            \Log::info('BillingRecord - Commission Calculation Start', [
                'encounter_id' => $data['encounter_id'],
                'appointment_id' => $encounter_details['appointment_id'],
                'payment_status' => $paymentStatus,
                'final_total_amount' => $finalTotalAmount,
                'bed_charges' => $bedCharges,
                'service_amount' => $serviceAmount,
                'multi_vendor_enabled' => multiVendor(),
            ]);

            // Update the appointment transaction
            AppointmentTransaction::where('appointment_id', $encounter_details['appointment_id'])
                ->update([
                    'total_amount' => $finalTotalAmount,
                    'payment_status' => $paymentStatus,
                ]);

            if ($encounter_details['doctor_id']) {
                $appointment = Appointment::findOrFail($encounter_details['appointment_id']);

                // Force update Appointment total_amount
                $appointment->update([
                    'total_amount' => $finalTotalAmount
                ]);

                // Calculate all commissions using the centralized service
                $distribution = CommissionCalculationService::calculateCommissionDistribution(
                    $billing_record, 
                    $appointment, 
                    (int) $paymentStatus
                );

                \Log::info('BillingRecord - Commission Distribution Calculated', [
                    'encounter_id' => $data['encounter_id'],
                    'distribution' => $distribution
                ]);

                // Save Doctor Commission
                if (!empty($distribution['doctor'])) {
                     $appointment->commission()->updateOrCreate(
                        ['user_type' => 'doctor'],
                        $distribution['doctor']
                    );
                }

                // Save Vendor Commission
                if (!empty($distribution['vendor']) && isset($distribution['vendor']['employee_id'])) {
                    $appointment->commission()->updateOrCreate(
                        ['user_type' => 'vendor'],
                        $distribution['vendor']
                    );
                }

                // Save Admin Commission
                if (!empty($distribution['admin'])) {
                    $appointment->commission()->updateOrCreate(
                        ['user_type' => 'admin'],
                        $distribution['admin']
                    );
                }
            } else {
                \Log::info('BillingRecord - Commission Calculation Skipped (No Doctor ID)', [
                    'encounter_id' => $data['encounter_id']
                ]);
            }
        } else {
            \Log::info('BillingRecord - Commission Calculation Not Triggered', [
                'encounter_id' => $data['encounter_id'],
                'appointment_id' => $encounter_details['appointment_id'] ?? null,
                'payment_status' => $data['payment_status'] ?? null,
            ]);
        }

        if ($request->has('encounter_status') && $request->encounter_status == 0 && $data['payment_status'] == 1) {

            PatientEncounter::where('id', $data['encounter_id'])->update(['status' => $request->encounter_status]);

            if ($encounter_details['appointment_id'] != null && $data['payment_status'] == 1) {

                $appointment = Appointment::where('id', $encounter_details['appointment_id'])->first();
                $clinic_data = Clinics::where('id', $appointment->clinic_id)->first();
                $receptionist = Receptionist::with('users')->where('clinic_id',$appointment->clinic_id)->first();
                // $data['service_name'] = $service_data->systemservice->name ?? '--'; // Removed undefined $service_data
                $data['clinic_name'] = $clinic_data->name ?? '--';
                if ($appointment && $appointment->status == 'check_in') {
                    $finalTotalAmount = $data['final_total_amount'] ?? 0;
                    $appointment->update([
                        'total_amount' => $finalTotalAmount,
                        'status' => 'checkout',
                    ]);
                    $startDate = Carbon::parse($appointment['start_date_time']);
                    $notification_data = [
                        'id' => $appointment->id,
                        'description' => $appointment->description,
                        'appointment_duration' => $appointment->duration,
                        'user_id' => $appointment->user_id,
                        'user_name' => optional($appointment->user)->first_name ?? default_user_name(),
                        'doctor_id' => $appointment->doctor_id,
                        'doctor_name' => optional($appointment->doctor)->first_name,
                        'appointment_date' => Carbon::parse($appointment->appointment_date)->format('d/m/Y'),
                        'appointment_time' => Carbon::parse($appointment->appointment_time)->format('h:i A'),
                        'appointment_services_names' => ClinicsService::with('systemservice')->find($appointment->service_id)->systemservice->name ?? '--',
                        'appointment_services_image' => optional($appointment->clinicservice)->file_url,
                        'appointment_date_and_time' => $startDate->format('Y-m-d H:i'),
                        'clinic_name' => optional($appointment->cliniccenter)->name,
                        'clinic_id' => optional($appointment->cliniccenter)->id,
                        'latitude' => null,
                        'longitude' => null,
                        'clinic_name' => $clinic_data->name,
                        'clinic_id' => $clinic_data->id,
                        'vendor_id' => $clinic_data->vendor_id,
                        'receptionist_id' => $clinic_data->receptionist->receptionist_id ?? $receptionist->receptionist_id ?? null,
                        'receptionist_name' => isset($receptionist) ? $receptionist->users->first_name.' '.$receptionist->users->last_name : 'unknown',

                    ];
                    $this->sendNotificationOnBookingUpdate('checkout_appointment', $notification_data);
                }
            }
        }

        $message = __('clinic.save_biiling_form');

        if ($request->is('api/*') || $request->wantsJson()) {
            $encounterId = $data['encounter_id'] ?? $request->input('encounter_id');

            $prescriptionsQuery = EncounterPrescription::query();
            
            // Only eager load medicine relationship if Medicine class exists
            if (class_exists('Modules\Pharma\Models\Medicine')) {
                $prescriptionsQuery->with('medicine:id,name');
            }
            
            $prescriptions = $prescriptionsQuery
                ->where('encounter_id', $encounterId)
                ->get()
                ->map(function ($prescription) {
                    return [
                        'id' => $prescription->id,
                        'encounter_id' => $prescription->encounter_id,
                        'medicine_id' => $prescription->medicine_id,
                        'medicine_name' => optional($prescription->medicine)->name,
                        'quantity' => $prescription->quantity,
                        'frequency' => $prescription->frequency,
                        'duration' => $prescription->duration,
                        'instruction' => $prescription->instruction,
                        'total_amount' => $prescription->total_amount,
                    ];
                });

            $responseData = $data;
            $responseData['encounter_id'] = $encounterId;
            $responseData['prescriptions'] = $prescriptions;

            return response()->json([
                'status' => true,
                'message' => $message,
                'data' => $responseData,
            ]);
        }

        return response()->json(['message' => $message, 'status' => true], 200);
    }
    public function billing_detail(Request $request)
    {
        $id = $request->id;
        $module_action = 'Billing Detail';
        $appointments = BillingRecord::with('user', 'doctor', 'clinicservice', 'clinic', 'billingItem', 'patientencounter.prescriptions')
            ->where('id', $id)
            ->first();
        // dd($appointments);
        $pharma = User::where('id', $appointments->pharma_id)->first();
        $billing = $appointments;
        $timezone = Setting::where('name', 'default_time_zone')->value('val') ?? 'UTC';
        $setting = Setting::where('name', 'date_formate')->first();
        $dateformate = $setting ? $setting->val : 'Y-m-d';
        $setting = Setting::where('name', 'time_formate')->first();
        $timeformate = $setting ? $setting->val : 'h:i A';
        $combinedFormat = $dateformate . ' ' . $timeformate;
        $prescriptionBilling = EncounterPrescriptionBillingDetail::where('encounter_id', $id)->first();
        $totalAmountWithExclusiveTax = $prescriptionBilling->total_amount ?? 0;
        $prescriptions = EncounterPrescription::with('billingDetail')->where('encounter_id', $id)->get();
        $totalMedicinePrice = \Currency::format($prescriptions->sum('total_amount'));
        $totalExclusiveTaxAmount = $prescriptionBilling->exclusive_tax_amount ?? 0;

        // Fetch bed allocations by patient_id (like encounter_detail_page)
        // But only show beds from open encounters (status == 1)
        $bedAllocations = collect();
        if ($billing && isset($billing['user_id'])) {
            $bedAllocations = \Modules\Bed\Models\BedAllocation::where('patient_id', $billing['user_id'])
                ->whereHas('patientEncounter', function($query) {
                    $query->where('status', 1); // Only show beds from open encounters
                })
                ->with(['patient', 'bedMaster.bedType', 'patientEncounter'])
                ->get();
        }

        return view('appointment::backend.billing_record.billing_detail', compact('module_action', 'billing', 'pharma', 'dateformate', 'timeformate', 'timezone', 'combinedFormat', 'totalAmountWithExclusiveTax', 'totalExclusiveTaxAmount', 'totalMedicinePrice', 'prescriptionBilling','bedAllocations'));

        // Fetch bed allocations by patient_id (like encounter_detail_page)
        // return view('appointment::backend.billing_record.billing_detail', compact('module_action', 'billing', 'dateformate', 'timeformate', 'timezone', 'combinedFormat', 'bedAllocations'));
    }

    public function EditBillingDetails(Request $request)
    {
        $encounter_id = $request->encounter_id;
        $data = [];
        $encounter_details = PatientEncounter::where('id', $encounter_id)->with('appointmentdetail', 'billingrecord')->first();
        if ($encounter_details->appointmentdetail) {
            $data['service_id'] = optional($encounter_details->appointmentdetail)->service_id ?? null;
            $data['payment_status'] = optional($encounter_details->appointmentdetail)->appointmenttransaction->payment_status ?? 0;
        } else {
            $data['service_id'] = optional($encounter_details->billingrecord)->service_id ?? null;
            $data['payment_status'] = optional($encounter_details->billingrecord)->payment_status ?? 0;
        }
        $data['billing_id'] = optional($encounter_details->billingrecord)->id ?? null;
        $data['final_discount'] = optional($encounter_details->billingrecord)->final_discount ?? 0;
        $data['final_discount_type'] = optional($encounter_details->billingrecord)->final_discount_type ?? 0;
        $data['final_discount_value'] = optional($encounter_details->billingrecord)->final_discount_value ?? 0;
        $data['appointment'] = $encounter_details->appointmentdetail;

        // Fetch bed allocations for this patient (for the modal)
        // But only show beds from open encounters (status == 1)
        $bedAllocations = collect();
        if ($encounter_details && isset($encounter_details->user_id)) {
            $bedAllocations = \Modules\Bed\Models\BedAllocation::where('patient_id', $encounter_details->user_id)
                ->whereHas('patientEncounter', function($query) {
                    $query->where('status', 1); // Only show beds from open encounters
                })
                ->with(['patient', 'bedMaster.bedType', 'patientEncounter'])
                ->get();
        }

        return response()->json(['data' => $data, 'status' => true, 'bedAllocations' => $bedAllocations]);
    }

    public function encounter_billing_detail(Request $request)
    {
        $id = $request->id;
        $module_action = 'Billing Detail';
        $appointments = BillingRecord::with('user', 'doctor', 'clinicservice', 'clinic', 'billingItem.clinicservice', 'patientencounter')
            ->where('id', $id)
            ->first();

        $billing = $appointments;

        // Settings
        $dateformate = Setting::where('name', 'date_formate')->value('val') ?? 'Y-m-d';
        $timeformate = Setting::where('name', 'time_formate')->value('val') ?? 'h:i A';
        $timezone = Setting::where('name', 'default_time_zone')->value('val') ?? 'UTC';
        $combinedFormat = $dateformate . ' ' . $timeformate;

        // Prescription Billing Details
        $prescriptionBilling = EncounterPrescriptionBillingDetail::where('encounter_id', $id)->first();
        $totalAmountWithExclusiveTax = $prescriptionBilling->total_amount ?? 0;
        $totalExclusiveTaxAmount = $prescriptionBilling->exclusive_tax_amount ?? 0;

        // Prescriptions with billing details
        $prescriptions = EncounterPrescription::with('billingDetail')
            ->where('encounter_id', $id)
            ->get();

        $totalMedicinePrice = \Currency::format($prescriptions->sum('total_amount'));

        // Get pharma user (ensure it's of role pharma if needed)
        $pharma = User::where('id', $appointments->pharma_id)
            ->whereHas('roles', function ($q) {
                $q->where('name', 'pharma');
            })
            ->first();

     
        // Fetch bed allocations by encounter_id (preferred) or patient_id (fallback)
        $bedAllocations = collect();
        $totalBedCharges = 0;
        
        if ($billing) {
            if (isset($billing['encounter_id']) && $billing['encounter_id']) {
                // Fetch by encounter_id if available (more specific)
                $bedAllocations = \Modules\Bed\Models\BedAllocation::where('encounter_id', $billing['encounter_id'])
                    ->with(['patient', 'bedMaster.bedType'])
                    ->get();
                
                // Calculate total bed charges from allocations
                if ($bedAllocations->isNotEmpty()) {
                    $totalBedCharges = $bedAllocations->sum('charge') ?? 0;
                }
            }
            
            // If no allocations found by encounter_id, try patient_id
            // But only include beds from open encounters (status == 1) to avoid including closed encounter charges
            if ($bedAllocations->isEmpty() && isset($billing['user_id']) && $billing['user_id']) {
                $bedAllocations = \Modules\Bed\Models\BedAllocation::where('patient_id', $billing['user_id'])
                    ->whereHas('patientEncounter', function($query) {
                        $query->where('status', 1); // Only include beds from open encounters
                    })
                    ->with(['patient', 'bedMaster.bedType', 'patientEncounter'])
                    ->get();
                
                // Calculate total bed charges from allocations
                if ($bedAllocations->isNotEmpty()) {
                    $totalBedCharges = $bedAllocations->sum('charge') ?? 0;
                }
            }
            
            // If still no bed charges calculated, use the value from billing record
            if ($totalBedCharges == 0 && isset($billing['bed_charges'])) {
                $totalBedCharges = $billing['bed_charges'] ?? 0;
            }
            
            // Update billing record with calculated bed charges
            if ($totalBedCharges > 0) {
                $billing['bed_charges'] = $totalBedCharges;
            }
        }

           return view('appointment::backend.billing_record.billing_detail', compact(
            'module_action',
            'billing',
            'dateformate',
            'timeformate',
            'timezone',
            'combinedFormat',
            'totalMedicinePrice',
            'totalExclusiveTaxAmount',
            'totalAmountWithExclusiveTax',
            'pharma',
            'prescriptionBilling',
            'bedAllocations'
        ));

    }


    public function saveBillingItems(Request $request)
    {
        $data = $request->all();
        $quantity = $data['quantity'] ?? 1;
        $unitPrice = $data['service_amount'];
        $totalInclusiveTax = 0;

        // Decode inclusive tax array only if provided
        if (isset($data['inclusive_tax']) && $data['inclusive_tax'] != null) {
            $inclusiveTaxes = json_decode($data['inclusive_tax'], true);

            foreach ($inclusiveTaxes as $tax) {
                if ($tax['type'] == 'fixed') {
                    $totalInclusiveTax += $tax['value'];
                } elseif ($tax['type'] == 'percent') {
                    $totalInclusiveTax += ($unitPrice * $tax['value']) / 100;
                }
            }
        }

        $discountAmount = 0;
        if (isset($data['discount_value'], $data['discount_type']) &&
            $data['discount_value'] != null && $data['discount_type'] != null) {
            $amountWithInclusiveTax = $unitPrice + $totalInclusiveTax;
            
            if ($data['discount_type'] == 'fixed') {
                $discountAmount = $data['discount_value'];
            } elseif ($data['discount_type'] == 'percentage') {
                $discountAmount = ($amountWithInclusiveTax * $data['discount_value']) / 100;
            }
        }

        $discountedUnitPrice = ($unitPrice + $totalInclusiveTax) - $discountAmount;
        $finalTotal = $discountedUnitPrice * $quantity;
        $data['inclusive_tax_amount'] = $totalInclusiveTax;
        $data['total_amount'] = $finalTotal;

        $item = ClinicsService::where('id', $data['item_id'])->first();

        $html = '';

        $data['item_name'] = $item ? $item->name : '';

        $billing_item = BillingItem::updateOrCreate(
            [
                'billing_id' => $data['billing_id'],
                'item_id' => $data['item_id'],
            ],
            $data
        );

        $message = __('clinic.save_billing_item');

        if ($request->is('api/*')) {
            return response()->json(['message' => $message, 'data' => $data, 'status' => true], 200);
        } else {
            if ($data['type'] === 'encounter_details') {

                $service_details = [];
                $html = '';

                $dataModel = BillingRecord::where('id', $data['billing_id'])->with('billingItem')->first();
                $encounter = PatientEncounter::where('id', $dataModel['encounter_id'])->first();

                if (!empty($dataModel)) {
                    $html = view('appointment::backend.patient_encounter.component.service_list', [
                        'data' => $dataModel,
                        'status' => $encounter['status']
                    ])->render();
                }

                $service_details['service_total'] = 0; // Default value
                $service_details['total_tax'] = 0;
                $service_details['total_amount'] = 0;

                $service_details['final_discount'] =  0;
                $service_details['final_discount_value'] =  0;
                $service_details['final_discount_type'] =  null;
                $service_details['final_discount_amount'] = 0;

                if (!empty($dataModel->billingItem) && is_array($dataModel->billingItem->toArray())) {
                    $billingItems = $dataModel->billingItem->toArray();
                    
                    $encounterDiscount = [
                        'type' => $dataModel['final_discount_type'] ?? 'percentage',
                        'value' => $dataModel['final_discount_value'] ?? 0,
                        'status' => ($dataModel['final_discount'] == 1 && $dataModel['final_discount_value'] > 0) ? 1 : 0,
                    ];
                    
                    $totals = \Modules\Appointment\Services\BillingCalculationService::calculateEncounterTotals(
                        $billingItems,
                        $encounterDiscount,
                        $dataModel->tax_data ?? null,
                        0
                    );
                    
                    $service_details['service_total'] = $totals['service_total'];
                    $service_details['final_discount'] = $dataModel['final_discount'] ?? 0;
                    $service_details['final_discount_value'] = $dataModel['final_discount_value'] ?? 0;
                    $service_details['final_discount_type'] = $dataModel['final_discount_type'] ?? null;
                    $service_details['final_discount_amount'] = $totals['encounter_discount_amount'];
                    $service_details['total_tax'] = $totals['exclusive_tax_total'];
                    $service_details['total_amount'] = $totals['total_amount'];
                }

                return response()->json([
                    'html' => $html,
                    'service_details' => $service_details,
                ]);
            } else {
                return response()->json(['message' => $message, 'data' => $data, 'status' => true], 200);
            }
        }
    }

    public function billing_item_list(Request $request)
    {
        $perPage = $request->input('per_page', 15);

        $query = BillingItem::with('clinicservice');
        if ($request->has('filter')) {
            $filters = $request->input('filter');
            if (isset($filters['name'])) {
                $query->where('name', 'like', '%' . $filters['name'] . '%');
            }
        }
        $billingItems = $query->orderBy('updated_at', 'desc')->paginate($perPage);
        $billingitemCollection = BillingItemResource::collection($billingItems);

        return response()->json([
            'status' => true,
            'data' => $billingitemCollection,
            'message' => __('appointment.lbl_billing_item_list'),
        ], 200);
    }

    public function billing_item_detail(Request $request)
    {
        $billingid = $request->billing_id;
        $data = [];
        if ($billingid != null) {
            $billingItems = BillingItem::with('clinicservice')
                ->where('billing_id', $billingid)
                ->get();

            foreach ($billingItems as $billingItem) {
                $name = optional($billingItem->clinicservice)->name;
                $data[] = [
                    'id' => $billingItem->id,
                    'billing_id' => $billingItem->billing_id,
                    'name' => $name,
                    'item_id' => $billingItem->item_id,
                    'service_price' => $billingItem->service_amount,
                    'total_amount' => $billingItem->total_amount,
                    'discount_value' => $billingItem->discount_value,
                    'discount_type' => $billingItem->discount_type,
                    'quantity' => $billingItem->quantity,
                ];
            }
        }

        return response()->json(['data' => $data, 'status' => true]);
    }
    public function editBillingItem(Request $request, $id)
    {
        $billing_item = BillingItem::where('id', $id)->first();

        return response()->json(['data' => $billing_item, 'status' => true]);
    }
    public function deleteBillingItem(Request $request, $id)
    {
        $billing_item = BillingItem::where('id', $id)->first();

        $billing_id = $billing_item->billing_id;

        $billing_item->forceDelete();

        if ($request->is('api/*')) {

            $message = __('appointment.billing_item_delete');

            return response()->json(['message' => $message, 'status' => true], 200);
        } else {

            $service_details = [];
            $html = '';

            $dataModel = BillingRecord::where('id', $billing_id)->with('billingItem')->first();
            $encounter = PatientEncounter::where('id', $dataModel['encounter_id'])->first();

            if (!empty($dataModel)) {
                $html = view('appointment::backend.patient_encounter.component.service_list', [
                    'data' => $dataModel,
                    'status' => $encounter['status']
                ])->render();
            }

            $service_details['service_total'] = 0; // Default value
            $service_details['total_tax'] = 0;
            $service_details['total_amount'] = 0;
            $service_details['final_discount'] =  0;
            $service_details['final_discount_value'] =  0;
            $service_details['final_discount_type'] =  null;
            $service_details['final_discount_amount'] = 0;

            if (!empty($dataModel->billingItem) && is_array($dataModel->billingItem->toArray())) {
                $billingItems = $dataModel->billingItem->toArray();
                
                $encounterDiscount = [
                    'type' => $dataModel['final_discount_type'] ?? 'percentage',
                    'value' => $dataModel['final_discount_value'] ?? 0,
                    'status' => ($dataModel['final_discount'] == 1 && $dataModel['final_discount_value'] > 0) ? 1 : 0,
                ];
                
                $totals = \Modules\Appointment\Services\BillingCalculationService::calculateEncounterTotals(
                    $billingItems,
                    $encounterDiscount,
                    $dataModel->tax_data ?? null,
                    0
                );
                
                $service_details['service_total'] = $totals['service_total'];
                $service_details['final_discount'] = $dataModel['final_discount'] ?? 0;
                $service_details['final_discount_value'] = $dataModel['final_discount_value'] ?? 0;
                $service_details['final_discount_type'] = $dataModel['final_discount_type'] ?? null;
                $service_details['final_discount_amount'] = $totals['encounter_discount_amount'];
                $service_details['total_tax'] = $totals['exclusive_tax_total'];
                $service_details['total_amount'] = $totals['total_amount'];
            }

            return response()->json([
                'html' => $html,
                'service_details' => $service_details,
            ]);
        }
    }

    public function getBillingItem($id)
    {
        $service_details = [];
        $html = '';

        $dataModel = BillingRecord::where('id', $id)->with('billingItem')->first();
        $encounter = PatientEncounter::with('bedAllocations')->where('id', $dataModel['encounter_id'])->first();

        $service_details['service_total'] = 0; // Default value
        $service_details['total_bed_charges'] = 0;
        $service_details['total_tax'] = 0;
        $service_details['total_amount'] = 0;

        $service_details['final_discount'] = 0;
        $service_details['final_discount_value'] = 0;
        $service_details['final_discount_type'] = 'percentage';
        $service_details['final_discount_amount'] = 0;

        $totalBedCharges = 0;
        if ($encounter) {
            $allBedAllocations = \Modules\Bed\Models\BedAllocation::where('encounter_id', $encounter->id)->get();
            
            if ($allBedAllocations->isEmpty() && isset($encounter->user_id)) {
                $allBedAllocations = \Modules\Bed\Models\BedAllocation::where('patient_id', $encounter->user_id)
                    ->whereHas('patientEncounter', function($query) {
                        $query->where('status', 1);
                    })
                    ->get();
            }
            
            if ($allBedAllocations->isNotEmpty()) {
                $totalBedCharges = $allBedAllocations->sum('charge') ?? 0;
            } elseif ($encounter->bedAllocations) {
                if (is_iterable($encounter->bedAllocations) && method_exists($encounter->bedAllocations, 'sum')) {
                    $totalBedCharges = $encounter->bedAllocations->sum('charge') ?? 0;
                } else {
                    $totalBedCharges = $encounter->bedAllocations->charge ?? 0;
                }
            }
        } elseif (isset($dataModel['bed_charges'])) {
            $totalBedCharges = $dataModel['bed_charges'] ?? 0;
        }
        if (!empty($dataModel->billingItem) && is_iterable($dataModel->billingItem) && $dataModel->billingItem->count() > 0) {
            $billingItems = $dataModel->billingItem->toArray();
            
            $encounterDiscount = [
                'type' => $dataModel->final_discount_type ?? 'percentage',
                'value' => $dataModel->final_discount_value ?? 0,
                'status' => (isset($dataModel->final_discount) && $dataModel->final_discount == 1 && isset($dataModel->final_discount_value) && $dataModel->final_discount_value > 0) ? 1 : 0,
            ];
            
            $taxData = $dataModel->tax_data ?? null;
            
            $totals = \Modules\Appointment\Services\BillingCalculationService::calculateEncounterTotals(
                $billingItems,
                $encounterDiscount,
                $taxData,
                $service_details['total_bed_charges'] ?? $totalBedCharges
            );
            
            $service_details['service_total'] = $totals['service_total']; 
            $service_details['total_inclusive_tax'] = $totals['total_inclusive_tax'];
            $service_details['subtotal'] = $totals['subtotal'];
            $service_details['service_discount_amount'] = $totals['total_service_discount'];
            $service_details['amount_after_service_discount'] = $totals['service_total']; // service_total in response is net amount
            $service_details['total_bed_charges'] = $totals['bed_charges'];
            
            $service_details['total_tax'] = $totals['exclusive_tax_total'];
            
            // Re-fetch tax details for breakdown (Service returns total only)
            // Note: service_total_after_encounter_discount is the base for exclusive tax
            $taxDetails = getBookingTaxamount($totals['service_total_after_encounter_discount'], $taxData);
            $service_details['tax_breakdown'] = $taxDetails['tax_details'] ?? [];
            
            $service_details['total_amount'] = $totals['final_total_amount']; // This is Total Amount
            $service_details['final_total_amount'] = $totals['final_total_amount'];
            
            if ($encounterDiscount['status'] == 1) {
                $service_details['final_discount'] = 1;
                $service_details['final_discount_value'] = $encounterDiscount['value'];
                $service_details['final_discount_type'] = $encounterDiscount['type'];
                $service_details['final_discount_amount'] = $totals['encounter_discount_amount'];
            }
            
        } else {
            // Empty items case
            $service_details['total_bed_charges'] = $totalBedCharges;
            $service_details['total_amount'] = ($service_details['service_total'] ?? 0) + ($service_details['total_tax'] ?? 0) + $totalBedCharges;
            $service_details['final_total_amount'] = $service_details['total_amount'];
            $service_details['subtotal'] = 0;
        }

        $service_details['total_bed_charges'] = $totalBedCharges;

        return response()->json([
            'service_details' => $service_details,
        ]);
    }

    public function CalculateDiscount(Request $request)
    {
        $service_details = [];

        $data = BillingRecord::where('id', $request->billing_id)->with('billingItem')->first();
        $encounter = PatientEncounter::with('bedAllocations')->where('id', $data['encounter_id'])->first();

        // Calculate bed charges from bed allocations
        // Note: bedAllocations is hasOne relationship, but we need to get all bed allocations
        $totalBedCharges = 0;
        if ($encounter) {
            // First try by encounter_id
            $allBedAllocations = \Modules\Bed\Models\BedAllocation::where('encounter_id', $encounter->id)->get();
            
            // If no bed allocations found by encounter_id, try by patient_id as fallback
            // But only include beds from open encounters (status == 1) to avoid including closed encounter charges
            if ($allBedAllocations->isEmpty() && isset($encounter->user_id)) {
                $allBedAllocations = \Modules\Bed\Models\BedAllocation::where('patient_id', $encounter->user_id)
                    ->whereHas('patientEncounter', function($query) {
                        $query->where('status', 1); // Only include beds from open encounters
                    })
                    ->get();
            }
            
            if ($allBedAllocations->isNotEmpty()) {
                $totalBedCharges = $allBedAllocations->sum('charge') ?? 0;
            } elseif ($encounter->bedAllocations) {
                // Fallback to relationship if direct query returns nothing
                if (is_iterable($encounter->bedAllocations) && method_exists($encounter->bedAllocations, 'sum')) {
                    $totalBedCharges = $encounter->bedAllocations->sum('charge') ?? 0;
                } else {
                    $totalBedCharges = $encounter->bedAllocations->charge ?? 0;
                }
            }
        } elseif (isset($data['bed_charges'])) {
            $totalBedCharges = $data['bed_charges'] ?? 0;
        }

        $service_details = [
            'service_total'         => 0,
            'total_bed_charges'     => 0,
            'total_tax'             => 0,
            'total_amount'          => 0,
            'final_discount_amount' => 0,
        ];

        if (!empty($data->billingItem) && is_array($data->billingItem->toArray())) {
            $billingItems = $data->billingItem->toArray();
            
            $encounterDiscount = [
                'type' => $request->discount_type ?? 'percentage',
                'value' => $request->discount_value ?? 0,
                'status' => ($request->discount_value > 0) ? 1 : 0,
            ];
            
            $totals = \Modules\Appointment\Services\BillingCalculationService::calculateEncounterTotals(
                $billingItems,
                $encounterDiscount,
                $data->tax_data ?? null,
                $totalBedCharges
            );
            
            $service_details['service_total'] = $totals['service_total'];
            $service_details['subtotal'] = $totals['subtotal'];
            $service_details['total_bed_charges'] = $totals['bed_charges'];
            $service_details['final_discount_amount'] = $totals['encounter_discount_amount'];
            $service_details['total_tax'] = $totals['exclusive_tax_total'];
            $service_details['total_amount'] = $totals['total_amount'];
            $service_details['final_total_amount'] = $totals['final_total_amount'];
            $service_details['amount_after_service_discount'] = $totals['service_total'];
            
            $taxDetails = getBookingTaxamount($totals['service_total_after_encounter_discount'], $data->tax_data ?? null);
            $service_details['tax_breakdown'] = $taxDetails['tax_details'] ?? [];
        }

        return response()->json([
            'service_details' => $service_details,
        ]);
    }

    public function SaveBillingData(Request $request)
    {
        $data = $request->all();
        $billingData = BillingRecord::where('encounter_id', $data['encount_id'])->with('billingItem')->first();
        $encounter = PatientEncounter::with('bedAllocations')->find($data['encount_id']);

        $pharmaId = $request->pharma_id
            ?? $request->pharma
            ?? ($data['pharma_id'] ?? null)
            ?? ($data['pharma'] ?? null)
            ?? ($encounter ? $encounter->pharma_id : null)
            ?? ($billingData ? $billingData->pharma_id : null);

        \Log::info('SaveBillingData - Pharma ID', [
            'encounter_id' => $data['encount_id'],
            'pharma_id' => $pharmaId,
        ]);

        $serviceDetails = [
            'service_total' => 0,
            'total_tax' => 0,
            'total_amount' => 0,
            'final_discount_amount' => 0,
            'bed_allocation_charges' => null,
            'bed_charges' => 0,
        ];

        if (!empty($billingData->billingItem)) {
            $billingItems = $billingData->billingItem->toArray();
            $bedCharges = 0;
            if ($encounter && $encounter->bedAllocations) {
                if (is_iterable($encounter->bedAllocations)) {
                    $bedCharges = $encounter->bedAllocations->sum('charge') ?? 0;
                } else {
                    $bedCharges = $encounter->bedAllocations->charge ?? 0;
                }
            }
            
            $encounterDiscount = [
                'type' => $request->final_discount_type ?? 'percentage',
                'value' => $request->final_discount_value ?? 0,
                'status' => ($request->final_discount == 1 && $request->final_discount_value > 0) ? 1 : 0,
            ];
            
            $tax_details = $billingData->appointmentTransaction->tax_data ?? null;
            
            $totals = \Modules\Appointment\Services\BillingCalculationService::calculateEncounterTotals(
                $billingItems,
                $encounterDiscount,
                $tax_details,
                $bedCharges
            );
            
            $serviceDetails['service_total'] = $totals['service_total'];
            $serviceDetails['bed_charges'] = $totals['bed_charges'];
            $serviceDetails['bed_allocation_charges'] = $encounter->bedAllocations ?? null;
            $serviceDetails['final_discount_amount'] = $totals['encounter_discount_amount'];
            $serviceDetails['total_tax'] = $totals['exclusive_tax_total'];
            $serviceDetails['total_amount'] = $totals['total_amount'];
            $serviceDetails['final_total_amount'] = $totals['final_total_amount'];
        }


        $paymentStatus = isset($data['payment_status']) ? (int)$data['payment_status'] : 0;
        if ($paymentStatus !== 0 && $paymentStatus !== 1) {
            $paymentStatus = 0;
        }
        
        $updateData = [
            'payment_status' => $paymentStatus,
            'final_discount' => $data['final_discount'] ?? 0,
            'final_discount_type' => $data['final_discount_type'] ?? null,
            'final_discount_value' => $data['final_discount_value'] ?? 0,
            'final_tax_amount' => $serviceDetails['total_tax'],
            'total_amount' => $serviceDetails['total_amount'],
            'final_total_amount' => $serviceDetails['final_total_amount'],
            'bed_charges' => $serviceDetails['bed_charges'],
            'bed_allocation_charges' => $serviceDetails['bed_allocation_charges'] ?? null,
        ];

        if ($pharmaId) {
            $updateData['pharma_id'] = $pharmaId;
        } elseif ($billingData->pharma_id) {
            $updateData['pharma_id'] = $billingData->pharma_id;
        }

        $billingData->update($updateData);
        $billingData->refresh();
        
        if ($pharmaId && $encounter && $encounter->pharma_id != $pharmaId) {
            $encounter->update(['pharma_id' => $pharmaId]);
        } elseif ($encounter && $encounter->pharma_id && !$pharmaId && !$billingData->pharma_id) {
            $billingData->update(['pharma_id' => $encounter->pharma_id]);
        }

        $encounterClosed = false;
        if ($paymentStatus == 1) {
            if ($encounter) {
                $encounterUpdateData = ['status' => 0];
                if ($pharmaId) {
                    $encounterUpdateData['pharma_id'] = $pharmaId;
                } elseif ($encounter->pharma_id) {
                    $encounterUpdateData['pharma_id'] = $encounter->pharma_id;
                }
                $encounter->update($encounterUpdateData);
                $encounterClosed = true;
            } else {
                $encounterUpdateData = ['status' => 0];
                if ($pharmaId) {
                    $encounterUpdateData['pharma_id'] = $pharmaId;
                }
                $encounterUpdate = PatientEncounter::where('id', $data['encount_id'])->update($encounterUpdateData);
                if ($encounterUpdate) {
                    $encounterClosed = true;
                }
            }
        }

        $encounter_details = PatientEncounter::find($data['encount_id']);
      
        if ($encounter_details && $encounter_details['appointment_id'] !== null && $paymentStatus == 1) {
            $finalTotalAmount = $billingData['final_total_amount'] ?? 0;
            
            // Calculate service amount (excluding bed charges) for commission calculations
            $bedCharges = $billingData['bed_charges'] ?? 0;
            $serviceAmount = $finalTotalAmount - $bedCharges; // Service amount for commission calculation

            \Log::info('SaveBillingData - Commission Calculation Start', [
                'encounter_id' => $data['encount_id'],
                'appointment_id' => $encounter_details['appointment_id'],
                'payment_status' => $paymentStatus,
                'final_total_amount' => $finalTotalAmount,
                'bed_charges' => $bedCharges,
                'service_amount' => $serviceAmount,
                'multi_vendor_enabled' => multiVendor(),
            ]);

            // Update the appointment transaction
            $transactionUpdated = AppointmentTransaction::where('appointment_id', $encounter_details['appointment_id'])
                ->update([
                    'total_amount' => $finalTotalAmount,
                    'payment_status' => $paymentStatus,
                    'transaction_type' => $data['payment_method'],
                ]);
            
            \Log::info('SaveBillingData - Appointment Transaction Updated', [
                'appointment_id' => $encounter_details['appointment_id'],
                'payment_status' => $paymentStatus,
                'total_amount' => $finalTotalAmount,
                'rows_affected' => $transactionUpdated,
            ]);

            if ($encounter_details['doctor_id']) {
                // Use centralized service for commission calculation
                $distribution = \Modules\Commission\Services\CommissionCalculationService::calculateCommissionDistribution(
                    $billingData, 
                    Appointment::find($encounter_details['appointment_id']), 
                    $paymentStatus
                );

                $appointment = Appointment::findOrFail($encounter_details['appointment_id']);

                // Save Doctor Commission
                if (!empty($distribution['doctor'])) {
                    $appointment->commission()->updateOrCreate(
                        ['user_type' => 'doctor'],
                        $distribution['doctor']
                    );
                }

                // Save Admin Commission
                if (!empty($distribution['admin'])) {
                    $appointment->commission()->updateOrCreate(
                        ['user_type' => 'admin'],
                        $distribution['admin']
                    );
                }

                // Save Vendor Commission
                if (!empty($distribution['vendor'])) {
                    $appointment->commission()->updateOrCreate(
                        ['user_type' => 'vendor'],
                        $distribution['vendor']
                    );
                }

                \Log::info('SaveBillingData - Commissions Distributed via Service', [
                    'encounter_id' => $data['encount_id'],
                    'doctor_amount' => $distribution['doctor']['commission_amount'] ?? 0,
                    'admin_amount' => $distribution['admin']['commission_amount'] ?? 0,
                    'vendor_amount' => $distribution['vendor']['commission_amount'] ?? 0,
                ]);
            } else {
                \Log::info('SaveBillingData - Commission Calculation Skipped', [
                    'encounter_id' => $data['encount_id'],
                    'appointment_id' => $encounter_details['appointment_id'] ?? null,
                    'doctor_id' => $encounter_details['doctor_id'] ?? null,
                    'reason' => 'No Doctor ID',
                ]);
            }
        } else {
            \Log::info('SaveBillingData - Commission Calculation Not Triggered', [
                'encounter_id' => $data['encount_id'],
                'appointment_id' => $encounter_details['appointment_id'] ?? null,
                'payment_status' => $paymentStatus,
            ]);
        }

        if ($data['payment_status'] == 1) {
            if ($encounter_details['appointment_id'] != null && $data['payment_status'] == 1) {
                $appointment = Appointment::where('id', $encounter_details['appointment_id'])->first();
                $clinic_data = Clinics::where('id', $appointment->clinic_id)->first();
                $receptionist = Receptionist::with('users')->where('clinic_id',$appointment->clinic_id)->first();
                if ($appointment && $appointment->status == 'check_in') {
                    $finalTotalAmount = $data['final_total_amount'] ?? 0;
                    $appointment->update([
                        'total_amount' => $finalTotalAmount,
                        'status' => 'checkout',
                    ]);
                    $startDate = Carbon::parse($appointment['start_date_time']);
                    $notification_data = [
                        'id' => $appointment->id,
                        'description' => $appointment->description,
                        'appointment_duration' => $appointment->duration,
                        'user_id' => $appointment->user_id,
                        'user_name' => optional($appointment->user)->first_name ?? default_user_name(),
                        'doctor_id' => $appointment->doctor_id,
                        'doctor_name' => optional($appointment->doctor)->first_name,
                        'clinic_name' => optional($appointment->cliniccenter)->name,
                        'clinic_id' => optional($appointment->cliniccenter)->id,
                        'appointment_date' => Carbon::parse($appointment->appointment_date)->format('d/m/Y'),
                        'appointment_time' => Carbon::parse($appointment->appointment_time)->format('h:i A'),
                        'appointment_services_names' => ClinicsService::with('systemservice')->find($appointment->service_id)->systemservice->name ?? '--',
                        'appointment_services_image' => optional($appointment->clinicservice)->file_url,
                        'appointment_date_and_time' => $startDate->format('Y-m-d H:i'),
                        'latitude' => null,
                        'longitude' => null,
                        'clinic_name' => $clinic_data->name,
                        'clinic_id' => $clinic_data->id,
                        'vendor_id' => $clinic_data->vendor_id,
                        'receptionist_id' => $clinic_data->receptionist->receptionist_id ?? $receptionist->receptionist_id ?? null,
                        'receptionist_name' => isset($receptionist) ? $receptionist->users->first_name.' '.$receptionist->users->last_name : 'unknown',

                    ];
                    $this->sendNotificationOnBookingUpdate('checkout_appointment', $notification_data);
                }
            }
        }


        // Get the final encounter status after all updates (verify it was actually closed)
        $encounterAfterUpdate = PatientEncounter::find($data['encount_id']);
        $encounterClosedStatus = $encounterClosed || ($encounterAfterUpdate && $encounterAfterUpdate->status == 0);
        
        // Refresh billing data to get latest pharma_id
        $billingData->refresh();
        
        \Log::info('SaveBillingData - Complete', [
            'encounter_id' => $data['encount_id'],
            'payment_status' => $paymentStatus,
            'encounter_closed' => $encounterClosedStatus,
            'pharma_id' => $encounterAfterUpdate ? $encounterAfterUpdate->pharma_id : null,
        ]);
        
        return response()->json([
            'message' => 'Billing details saved successfully',
            'status' => true,
            'encounter_closed' => $encounterClosedStatus,
            'payment_status' => $paymentStatus,
            'data' => [
                'payment_status' => $paymentStatus,
                'encounter_closed' => $encounterClosedStatus,
                'final_total_amount' => $billingData->final_total_amount,
            ]
        ]);
    }

    /**
     * Normalize tax data structure before storing in database
     * Ensures percentage values are preserved correctly
     * 
     * @param mixed $taxData Raw tax data from service
     * @return array Normalized tax data structure
     */
    private function normalizeTaxDataForStorage($taxData): array
    {
        if (!is_array($taxData)) {
            return [];
        }

        $normalizedTaxData = [];
        
        foreach ($taxData as $tax) {
            $taxItem = is_array($tax) ? $tax : (array) $tax;
            
            $normalizedTaxData[] = [
                'title' => $taxItem['title'] ?? ($taxItem['name'] ?? 'Tax'),
                'name' => $taxItem['name'] ?? ($taxItem['title'] ?? 'Tax'),
                'type' => $taxItem['type'] ?? 'percent',
                'value' => $taxItem['value'] ?? ($taxItem['percent'] ?? 0),
                'percent' => $taxItem['percent'] ?? ($taxItem['value'] ?? 0),
                'tax_type' => $taxItem['tax_type'] ?? ($taxItem['tax_scope'] ?? 'exclusive'),
                'tax_scope' => $taxItem['tax_scope'] ?? ($taxItem['tax_type'] ?? 'exclusive'),
                'status' => $taxItem['status'] ?? 1,
            ];
        }
        
        return $normalizedTaxData;
    }
}

