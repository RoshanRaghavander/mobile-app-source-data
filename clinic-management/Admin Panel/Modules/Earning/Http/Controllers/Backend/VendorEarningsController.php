<?php

namespace Modules\Earning\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\CustomField\Models\CustomField;
use Modules\CustomField\Models\CustomFieldGroup;
use Yajra\DataTables\DataTables;
use Modules\Earning\Models\Earning;
use App\Models\User;
use Currency;
use Modules\Commission\Models\CommissionEarning;
use Modules\Appointment\Models\Appointment;
use Modules\Earning\Models\EmployeeEarning;
use Modules\Clinic\Models\Clinics;

class VendorEarningsController extends Controller
{
    public function __construct()
    {
        // Page Title
        $this->module_title = 'earning.clinicadmin_earning';
        // module name
        $this->module_name = 'vendor-earnings';

        // module icon
        $this->module_icon = 'fa-solid fa-clipboard-list';

        view()->share([
            'module_title' => $this->module_title,
            'module_icon' => $this->module_icon,
            'module_name' => $this->module_name,
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = [
            'status' => $request->status,
        ];

        $module_action = 'List';
        $columns = CustomFieldGroup::columnJsonValues(new Earning());
        $customefield = CustomField::exportCustomFields(new Earning());

        $export_import = true;
        $export_columns = [
            [
                'value' => 'name',
                'text' => ' Name',
            ]
        ];
        $export_url = route('backend.vendor-earnings.export');

        return view('earning::backend.vendor-earnings.index_datatable', compact('module_action', 'filter', 'columns', 'customefield', 'export_import', 'export_columns', 'export_url'));
    }

    public function index_data(DataTables $datatable)
    {
        // dd('test');
        $module_name = $this->module_name;

        // Log: Check all commission earnings with vendor type
        $allVendorCommissions = \Modules\Commission\Models\CommissionEarning::where('user_type', 'vendor')
            ->where('commission_status', 'unpaid')
            ->get();

        \Log::info('Vendor Earnings - All Vendor Commissions', [
            'total_vendor_commissions' => $allVendorCommissions->count(),
            'commissions' => $allVendorCommissions->map(function ($c) {
                return [
                    'id' => $c->id,
                    'employee_id' => $c->employee_id,
                    'user_type' => $c->user_type,
                    'commission_status' => $c->commission_status,
                    'commissionable_type' => $c->commissionable_type,
                    'commissionable_id' => $c->commissionable_id,
                    'commission_amount' => $c->commission_amount,
                ];
            })->toArray()
        ]);

        // Log: Check commission earnings with Appointment type
        $appointmentCommissions = \Modules\Commission\Models\CommissionEarning::where('user_type', 'vendor')
            ->where('commission_status', 'unpaid')
            ->where('commissionable_type', 'Modules\Appointment\Models\Appointment')
            ->get();

        \Log::info('Vendor Earnings - Appointment Type Commissions', [
            'total_appointment_commissions' => $appointmentCommissions->count(),
            'commissions' => $appointmentCommissions->map(function ($c) {
                return [
                    'id' => $c->id,
                    'employee_id' => $c->employee_id,
                    'commissionable_id' => $c->commissionable_id,
                    'commission_amount' => $c->commission_amount,
                ];
            })->toArray()
        ]);

        // Log: Check unique vendor employee IDs
        $vendorEmployeeIds = \Modules\Commission\Models\CommissionEarning::where('user_type', 'vendor')
            ->where('commission_status', 'unpaid')
            ->where('commissionable_type', 'Modules\Appointment\Models\Appointment')
            ->distinct('employee_id')
            ->pluck('employee_id');

        \Log::info('Vendor Earnings - Vendor Employee IDs', [
            'total_vendors' => $vendorEmployeeIds->count(),
            'vendor_ids' => $vendorEmployeeIds->toArray()
        ]);

        // Log: Check if these users exist
        if ($vendorEmployeeIds->isNotEmpty()) {
            $vendorUsers = \App\Models\User::whereIn('id', $vendorEmployeeIds)->get();
            \Log::info('Vendor Earnings - Vendor Users Found', [
                'total_users' => $vendorUsers->count(),
                'users' => $vendorUsers->map(function ($u) {
                    return [
                        'id' => $u->id,
                        'name' => $u->first_name . ' ' . $u->last_name,
                        'email' => $u->email,
                        'user_type' => $u->user_type,
                    ];
                })->toArray()
            ]);
        }

        $query = User::select('users.*')
            ->with('commission_earning')
            ->with('commissionData')
            ->whereHas('commission_earning', function ($q) {
                $q->where('commission_status', 'unpaid')
                    ->where('user_type', 'vendor')
                    ->where('commissionable_type', 'Modules\Appointment\Models\Appointment');
            })->orderBy('updated_at', 'desc');

        // Log: Check query result count
        $queryCount = $query->count();
        \Log::info('Vendor Earnings - Query Result Count', [
            'users_found' => $queryCount,
            'query_sql' => $query->toSql(),
            'query_bindings' => $query->getBindings()
        ]);

        return $datatable->eloquent($query)
            ->addColumn('action', function ($data) use ($module_name) {
                \Log::info('Vendor Earnings - Processing User', [
                    'user_id' => $data->id,
                    'user_name' => $data->first_name . ' ' . $data->last_name,
                    'user_type' => $data->user_type,
                ]);

                // Get all vendor commissions for this user first
                $allCommissions = $data->commission_earning()
                    ->where('commission_status', 'unpaid')
                    ->where('user_type', 'vendor')
                    ->get();

                \Log::info('Vendor Earnings - All Commissions for User', [
                    'user_id' => $data->id,
                    'total_commissions' => $allCommissions->count(),
                    'commissions' => $allCommissions->map(function ($c) {
                        return [
                            'id' => $c->id,
                            'commissionable_id' => $c->commissionable_id,
                            'commissionable_type' => $c->commissionable_type,
                            'commission_amount' => $c->commission_amount,
                        ];
                    })->toArray()
                ]);

                // Filter by appointment status
                $commissionData = $data->commission_earning()
                    ->whereHas('getAppointment', function ($query) {
                    $query->where('status', 'checkout');
                })
                    ->where('commission_status', 'unpaid')
                    ->where('user_type', 'vendor');

                // Log appointments status
                $appointmentIds = $allCommissions->pluck('commissionable_id')->unique();
                if ($appointmentIds->isNotEmpty()) {
                    $appointments = \Modules\Appointment\Models\Appointment::whereIn('id', $appointmentIds)->get();
                    \Log::info('Vendor Earnings - Appointment Statuses', [
                        'user_id' => $data->id,
                        'appointments' => $appointments->map(function ($a) {
                            return [
                                'id' => $a->id,
                                'status' => $a->status,
                            ];
                        })->toArray()
                    ]);
                }

                $commissionAmount = $commissionData->sum('commission_amount');
                $totalAppointment = $commissionData->distinct('commissionable_id')->count();

                \Log::info('Vendor Earnings - Filtered Commission Data', [
                    'user_id' => $data->id,
                    'commission_amount' => $commissionAmount,
                    'total_appointment' => $totalAppointment,
                    'filtered_commissions_count' => $commissionData->count(),
                ]);

                $data['total_pay'] = $commissionAmount;
                $data['commission'] = $commissionData->get();
                $data['total_appointment'] = $totalAppointment;

                return view('earning::backend.vendor-earnings.action_column', compact('module_name', 'data'));
            })

            ->editColumn('user_id', function ($data) {
                return view('earning::backend.vendor-earnings.user_id', compact('data'));
            })
            ->filterColumn('user_id', function ($query, $keyword) {
                if (!empty($keyword)) {
                    $query->where('first_name', 'like', '%' . $keyword . '%')->orWhere('last_name', 'like', '%' . $keyword . '%')->orWhere('email', 'like', '%' . $keyword . '%');
                }
            })
            ->orderColumn('user_id', function ($query, $order) {
                $query->orderByRaw("CONCAT(first_name, ' ', last_name) $order");
            }, 1)

            ->editColumn('total_appointment', function ($data) {

                if ($data->total_appointment > 0) {
                    $clinic_ids = Clinics::where('vendor_id', $data->id)->pluck('id')->toArray();
                    $clinic_ids_string = implode(',', $clinic_ids);

                    return "<b><a href='" . route('backend.appointments.index', ['clinic_id' => $clinic_ids_string]) . "' data-assign-module='" . $data->id . "'  class='text-primary text-nowrap px-1' data-bs-toggle='tooltip' title='View Clinic Admin Appointments'>" . $data->total_appointment . "</a> </b>";
                } else {

                    return "<b><span  data-assign-module='" . $data->id . "'  class='text-primary text-nowrap px-1' data-bs-toggle='tooltip' title='View Clinic Admin Appointments'>0</span>";
                }

            })
            ->editColumn('total_service_amount', function ($data) {
                // For Vendor/Clinic, show Total Revenue without exclusive tax and bed charges
                $totalEarning = 0;

                $commissionableIds = $data['commission']->pluck('commissionable_id')->unique();
                if ($commissionableIds->isNotEmpty()) {
                    $appointments = Appointment::whereIn('id', $commissionableIds)
                        ->with(['appointmenttransaction', 'patientEncounter.billingrecord'])
                        ->get();

                    foreach ($appointments as $app) {
                        $fullAmount = 0;
                        if ($app->patientEncounter && $app->patientEncounter->billingrecord) {
                            $billingRecord = $app->patientEncounter->billingrecord;
                            $finalTotal = $billingRecord->final_total_amount ?? 0;
                            $exclusiveTax = $billingRecord->final_tax_amount ?? 0;
                            $bedCharges = $billingRecord->bed_charges ?? 0;

                            // Total without exclusive tax and bed charges
                            $fullAmount = $finalTotal - $exclusiveTax - $bedCharges;
                        } else {
                            $fullAmount = $app->appointmenttransaction->total_amount ?? $app->total_amount ?? 0;
                        }
                        $totalEarning += $fullAmount;
                    }
                }

                $data['totalServiceAmount'] = $totalEarning;
                return Currency::format($totalEarning);
            })

            ->addColumn('admin_earnings', function ($data) {
                $totalAdminEarning = 0;
                $commissionableIds = $data['commission']->pluck('commissionable_id')->unique();

                if ($commissionableIds->isNotEmpty()) {
                    $totalAdminEarning = CommissionEarning::whereIn('commissionable_id', $commissionableIds)
                        ->where('user_type', 'admin')
                        ->where('commission_status', 'unpaid')
                        ->sum('commission_amount');
                }

                return Currency::format($totalAdminEarning);
            })

            ->addColumn('clinicadmin_earning', function ($data) {
                // Clinic Earning = Vendor/Clinic Commission + Bed Charges
                // Vendor commission is (Service - Doctor - Admin).
                // Bed charges were deducted before calculation, so they belong to Clinic.
    
                $vendorCommission = $data['commission']->sum('commission_amount');

                $totalBedCharges = 0;
                $commissionableIds = $data['commission']->pluck('commissionable_id')->unique();

                if ($commissionableIds->isNotEmpty()) {
                    // Efficiently sum bed charges
                    $totalBedCharges = \Modules\Appointment\Models\BillingRecord::whereHas('patientencounter', function ($q) use ($commissionableIds) {
                        $q->whereIn('appointment_id', $commissionableIds);
                    })->sum('bed_charges');
                }

                $clinicEarning = $vendorCommission + $totalBedCharges;

                return Currency::format($clinicEarning);
            })
            ->addColumn('total_commission_earn', function ($data) {
                $commissionAmount = $data['commission']->sum('commission_amount');
                return Currency::format($commissionAmount);
            })

            ->orderColumn('total_service_amount', function ($query, $order) {
                $query->orderBy(new Expression('(SELECT SUM(service_price) FROM booking_services WHERE employee_id = users.id)'), $order);
            }, 1)

            ->addIndexColumn()
            ->rawColumns(['action', 'image', 'user_id', 'total_commission_earn', 'total_appointment', 'admin_earnings', 'clinicadmin_earning'])
            ->toJson();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('earning::create');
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
        return view('earning::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('earning::edit');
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
}
