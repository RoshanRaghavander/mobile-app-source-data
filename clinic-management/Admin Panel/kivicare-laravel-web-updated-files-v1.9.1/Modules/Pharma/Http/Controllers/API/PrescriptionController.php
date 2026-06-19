<?php

namespace Modules\Pharma\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Appointment\Models\EncounterPrescription;
use Modules\Appointment\Models\PatientEncounter;
use Modules\Appointment\Transformers\PrescriptionRescource;
use App\Http\Resources\PatientEncounterResource;
use App\Http\Resources\PatientEncounterDetailResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\Pharma\Models\Medicine;
use Modules\Commission\Models\Commission;
use Modules\Commission\Models\CommissionEarning;
use Modules\Appointment\Models\EncounterPrescriptionBillingDetail;
use Modules\Tax\Models\Tax;
use Modules\Commission\Models\EmployeeCommission;
use App\Models\User;
use Modules\Commission\Services\CommissionCalculationService;

class PrescriptionController extends Controller
{

    public function list(Request $request)
    {
        try {
            $perPage = $request->input('per_page', 10);
            $user = auth()->user();

            $query = PatientEncounter::where('status', 0)
                ->whereHas('prescriptions')
                ->with(['prescriptions.medicine', 'billingrecord', 'user']);

            // Apply role-based filtering
            $this->applyRoleBasedFilter($query, $user, $request);

            // Apply additional filters
            $this->applyPatientFilter($query, $request);
            $this->applyDoctorFilter($query, $request);
            $this->applyPrescriptionStatusFilter($query, $request);
            $this->applyPaymentStatusFilter($query, $request);
            $this->applyCommissionFilter($query, $request);

            $results = $query->orderByDesc('id')->paginate($perPage);

            return comman_custom_response([
                'code' => 200,
                'status' => true,
                'message' => __('pharma::messages.prescription_list'),
                'data' => PatientEncounterResource::collection($results)
            ], 200);
        } catch (\Throwable $e) {
            \Log::error('API prescription list error: ' . $e->getMessage());
            return comman_custom_response([
                'code' => 500,
                'status' => false,
                'message' => 'Something went wrong while fetching Prescription list.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Apply role-based filtering for prescriptions
     */
    private function applyRoleBasedFilter($query, $user, Request $request)
    {
        if (!$user) {
            return;
        }

        if ($user->hasRole('pharma')) {
            // Pharma users: filter encounters that have prescriptions with medicines from this pharma user
            $pharmaId = $request->input('pharma_id', $user->id);
            $query->whereHas('prescriptions.medicine', function ($q) use ($pharmaId) {
                $q->where('pharma_id', $pharmaId);
            });
            
            // Also filter by clinic_id if user has one
            if ($user->clinic_id) {
                $query->where('clinic_id', $user->clinic_id);
            }
            return;
        }

        if ($user->hasRole('vendor')) {
            // Vendor/clinic admin: filter encounters from their clinics
            $query->whereHas('clinic', function ($q) use ($user) {
                $q->where('vendor_id', $user->id);
            });
            return;
        }

        // For other roles, use clinic_id if available
        if ($user->clinic_id) {
            $query->where('clinic_id', $user->clinic_id);
        }
    }

    /**
     * Apply patient filter
     */
    private function applyPatientFilter($query, Request $request)
    {
        $patientName = $request->input('patient_name');
        
        if (empty($patientName)) {
            return;
        }

        $patientIds = $this->parseFilterIds($patientName);
        if (!empty($patientIds)) {
            $query->whereIn('user_id', $patientIds);
        }
    }

    /**
     * Apply doctor filter
     */
    private function applyDoctorFilter($query, Request $request)
    {
        $doctorName = $request->input('doctor_name');
        
        if (empty($doctorName)) {
            return;
        }

        $doctorIds = $this->parseFilterIds($doctorName);
        if (!empty($doctorIds)) {
            $query->whereIn('doctor_id', $doctorIds);
        }
    }

    /**
     * Apply prescription status filter
     */
    private function applyPrescriptionStatusFilter($query, Request $request)
    {
        $status = $request->input('status');
        
        if (empty($status)) {
            return;
        }

        $statusMap = [
            'Pending' => 0,
            'Completed' => 1
        ];

        $statusValues = $this->mapStatusValues($status, $statusMap);
        if (!empty($statusValues)) {
            $query->whereIn('prescription_status', $statusValues);
        }
    }

    /**
     * Apply payment status filter
     */
    private function applyPaymentStatusFilter($query, Request $request)
    {
        $paymentStatus = $request->input('payment_status');
        $columnStatus = $request->input('column_status');

        // Use column_status if provided, otherwise use payment_status
        $status = $columnStatus ?? $paymentStatus;
        
        if (empty($status)) {
            return;
        }

        $statusMap = [
            'Pending' => 0,
            'Paid' => 1
        ];

        $statusValues = $this->mapStatusValues($status, $statusMap);
        if (!empty($statusValues)) {
            $query->whereIn('prescription_payment_status', $statusValues);
        }
    }

    /**
     * Apply commission filter for pharma earnings
     */
    private function applyCommissionFilter($query, Request $request)
    {
        $employeeId = $request->input('pharma_prescription_user');
        $specialMatch = $request->input('special_match');

        if (empty($employeeId) || empty($specialMatch)) {
            return;
        }

        $commissionableIds = CommissionEarning::where('user_type', 'pharma')
            ->where('commission_status', 'unpaid')
            ->where('commissionable_type', PatientEncounter::class)
            ->where('employee_id', $employeeId)
            ->pluck('commissionable_id');

        if ($commissionableIds->isNotEmpty()) {
            $query->whereIn('id', $commissionableIds)
                ->where('prescription_status', 1)
                ->where('prescription_payment_status', 1);
        }
    }

    /**
     * Parse filter IDs from string or array
     */
    private function parseFilterIds($value)
    {
        if (is_array($value)) {
            return array_map('trim', $value);
        }

        $ids = explode(',', $value);
        return array_map('trim', $ids);
    }

    /**
     * Map status values using status map
     */
    private function mapStatusValues($status, $statusMap)
    {
        $statusValues = $this->parseFilterIds($status);
        $mappedValues = [];

        foreach ($statusValues as $statusValue) {
            if (is_string($statusValue) && isset($statusMap[$statusValue])) {
                $mappedValues[] = $statusMap[$statusValue];
            } else {
                $mappedValues[] = $statusValue;
            }
        }

        return $mappedValues;
    }


    public function detail(Request $request)
    {
        $user = auth()->user();
        $patientEncounter = PatientEncounter::with([
            'user',
            'doctor',
            'encounterPrescription.medicine.form',
            'encounterPrescription.medicine.category',
            'billingDetail'
        ])->where('id', $request->id)->first();
        if (!$patientEncounter) {
        return comman_custom_response([
                'code' => 404,
                'status' => false,
                'message' => __("pharma::messages.patient_encounter_not_found"),
            ], 404);
        }

        $patientEncounterCollection = new PatientEncounterDetailResource($patientEncounter);
         return comman_custom_response([
                'code' => 200,
                'status' => true,
                'message' => __('pharma::messages.prescription_detail'),
                'data' => $patientEncounterCollection
        ], 200);

    }
    public function edit(Request $request)
    {
        try {
            $patientEncounter = PatientEncounter::findOrFail($request->id);
            $patientEncounterData = new PatientEncounterResource($patientEncounter);
            return comman_custom_response([
                'code' => 200,
                'status' => true,
                'message' => __("pharma::messages.prescription_list"),
                'data' => $patientEncounterData,
            ], 200);

        } catch (ModelNotFoundException $e) {
            return comman_custom_response([
                'code' => 404,
                'status' => false,
                'message' => __("pharma::messages.medicine_form_not_found"),
            ], 404);

        } catch (\Throwable $e) {
            \Log::error('MedicineForm edit error: ' . $e->getMessage());

            return comman_custom_response([
                'code' => 500,
                'status' => false,
                'message' => __("pharma::messages.something_went_wrong"),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $data = $request->all();
            $updated = PatientEncounter::where('id', $id)->update($data);
            if (!$updated) {
                return comman_custom_response([
                    'code' => 404,
                    'status' => false,
                    'message' => __("pharma::messages.medicine_form_not_found"),
                ], 404);
            }

            $patientEncounter = PatientEncounter::find($id);
            $patientEncounterData = new PatientEncounterResource($patientEncounter);

            return comman_custom_response([
                'code' => 200,
                'status' => true,
                'message' => __("pharma::messages.prescription_list"),
                'data' => $patientEncounterData,
            ], 200);

        } catch (\Throwable $e) {
            \Log::error('MedicineForm edit error: ' . $e->getMessage());

            return comman_custom_response([
                'code' => 500,
                'status' => false,
                'message' => __("pharma::messages.something_went_wrong"),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function medicineEdit(Request $request, $id)
    {
        try {
            // Get new values from request
            $medicineId = $request->input('medicine_id');
            $quantity = $request->input('quantity');
            $frequency = $request->input('frequency');
            $duration = $request->input('duration');
            $instruction = $request->input('instruction');
            $encounterId = $request->input('encounter_id');

            $encouterPresctiption = EncounterPrescription::where('medicine_id',$medicineId)->where('encounter_id',$encounterId)->first();

            // Find the new medicine
            $medicine = Medicine::findOrFail($medicineId);

            // Update fields
            $encouterPresctiption->medicine_id = $medicineId;
            $encouterPresctiption->quantity = $quantity;
            $encouterPresctiption->frequency = $frequency;
            $encouterPresctiption->duration = $duration;
            $encouterPresctiption->instruction = $instruction;

            // Update name and price based on new medicine and quantity
            $encouterPresctiption->name = $medicine->name ;
            $encouterPresctiption->medicine_price = $medicine->selling_price * $quantity;

            // Inclusive Tax Logic
            $inclusive_tax_amount = 0;
            if ($medicine->is_inclusive_tax == 1) {
                $inclusiveTaxes = Tax::where(['category' => 'medicine', 'tax_type' => 'inclusive', 'status' => 1])->get();
                $encouterPresctiption->inclusive_tax = $inclusiveTaxes->toJson();

                foreach ($inclusiveTaxes as $tax) {
                    $inclusive_tax_amount += $tax->type === 'percent'
                        ? ($encouterPresctiption->medicine_price * $tax->value) / 100
                        : $tax->value;
                }
            }
            $encouterPresctiption->inclusive_tax_amount = $inclusive_tax_amount;
            $encouterPresctiption->total_amount = $encouterPresctiption->medicine_price + $inclusive_tax_amount;

            $encouterPresctiption->save();

            // Recalculate encounter subtotal and exclusive tax
            $encounterId = $encouterPresctiption->encounter_id;
            $subtotal = EncounterPrescription::where('encounter_id', $encounterId)
                ->selectRaw('SUM(medicine_price + COALESCE(inclusive_tax_amount, 0)) as subtotal')
                ->first()
                ->subtotal ?? 0;

            $exclusiveTaxAmount = 0;
            $exclusiveTaxes = Tax::where([
                'category' => 'medicine',
                'module_type'  => 'medicine',
                'status' => 1,
                'tax_type' => 'exclusive'
            ])->get();

            $exclusiveTaxesArray = [];
            foreach ($exclusiveTaxes as $tax) {
                if ($tax->type === 'percent') {
                    $taxAmount = ($subtotal * $tax->value) / 100;
                } else {
                    $taxAmount = $tax->value;
                }
                $exclusiveTaxAmount += $taxAmount;
                $taxData = $tax->toArray();
                $taxData['amount'] = $taxAmount;
                $exclusiveTaxesArray[] = $taxData;
            }

            $grandTotal = $subtotal + $exclusiveTaxAmount;

            EncounterPrescriptionBillingDetail::updateOrCreate(
                ['encounter_id' => $encounterId],
                [
                    'exclusive_tax' => $exclusiveTaxesArray,
                    'exclusive_tax_amount' => $exclusiveTaxAmount,
                    'total_amount' => $grandTotal,
                ]
            );

            return comman_custom_response([
                'code' => 200,
                'status' => true,
                'message' => __("pharma::messages.medicine_updated"),
            ], 200);

        } catch (ModelNotFoundException $e) {
            return comman_custom_response([
                'code' => 404,
                'status' => false,
                'message' => __("pharma::messages.medicine_form_not_found"),
            ], 404);
        } catch (\Throwable $e) {
            \Log::error('MedicineForm edit error: ' . $e->getMessage());
            return comman_custom_response([
                'code' => 500,
                'status' => false,
                'message' => __("pharma::messages.something_went_wrong"),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function medicineDelete(Request $request, $id)
    {
        try{

            $prescription = EncounterPrescription::findOrFail($id);
            $encounterId  = $prescription->encounter_id;

            // Delete the prescription
            $prescription->delete();

            // Recalculate subtotal after deletion
            $totalMedicines = EncounterPrescription::where('encounter_id', $encounterId)
                ->selectRaw('SUM(medicine_price + COALESCE(inclusive_tax_amount, 0)) as subtotal')
                ->first();

            $subtotal = $totalMedicines->subtotal ?? 0;

            // Recalculate exclusive tax
            $exclusiveTaxAmount = 0;
            $exclusiveTaxes     = Tax::where([
                'category' => 'medicine',
                'module_type'  => 'medicine',
                'status'   => 1,
                'tax_type' => 'exclusive',
            ])->get();

            foreach ($exclusiveTaxes as $tax) {
                $exclusiveTaxAmount += ($tax->type === 'percent')
                ? ($subtotal * $tax->value) / 100
                : $tax->value;
            }

            $grandTotal = $subtotal + $exclusiveTaxAmount;

            // Update billing detail
            $exclusiveTaxAmount = 0;
            $exclusiveTaxes = Tax::where([
                'category' => 'medicine',
                'module_type'  => 'medicine',
                'status' => 1,
                'tax_type' => 'exclusive'
            ])->get();

            $exclusiveTaxesArray = [];

            foreach ($exclusiveTaxes as $tax) {
                if ($tax->type === 'percent') {
                    $taxAmount = round(($subtotal * $tax->value) / 100, 2);
                } else {
                    $taxAmount = round($tax->value, 2);
                }

                $exclusiveTaxAmount += $taxAmount;

                $taxData = $tax->toArray();
                $taxData['amount'] = $taxAmount;

                $exclusiveTaxesArray[] = $taxData;
            }

            $grandTotal = $subtotal + $exclusiveTaxAmount;

            // Create or update billing detail for this encounter
            EncounterPrescriptionBillingDetail::updateOrCreate(
                ['encounter_id' => $encounterId],
                [
                    'exclusive_tax' => $exclusiveTaxesArray,
                    'exclusive_tax_amount' => $exclusiveTaxAmount,
                    'total_amount' => $grandTotal,
                ]
            );

            return comman_custom_response([
                'code' => 200,
                'status' => true,
                'message' => __("pharma::messages.medicine_deleted"),
            ], 200);
        } catch (ModelNotFoundException $e) {
            return comman_custom_response([
                'code' => 404,
                'status' => false,
                'message' => __("pharma::messages.medicine_form_not_found"),
            ], 404);
        } catch (\Throwable $e) {
            \Log::error('MedicineForm edit error: ' . $e->getMessage());

            return comman_custom_response([
                'code' => 500,
                'status' => false,
                'message' => __("pharma::messages.something_went_wrong"),
                'error' => $e->getMessage()
            ], 500);
        }
    }

     public function updatePrescriptionStatus(Request $request)
    {
        try {
            $encounterId = $request->input('encounter_id');
            $status      = $request->input('status');

            $patientEncounter = PatientEncounter::find($encounterId);
            if (!$patientEncounter) {
                return comman_custom_response([
                    'code' => 404,
                    'status' => false,
                    'message' => 'Encounter not found',
                ], 404);
            }

            // Step 1: Always update prescription status
            $patientEncounter->update(['prescription_status' => $status]);
            $prescriptions = EncounterPrescription::where('encounter_id', $encounterId)->get();

            if ($status == 1) {
                $adjustedMedicines = [];
                foreach ($prescriptions as $prescription) {
                    $medicine = Medicine::find($prescription->medicine_id);
                    if ($medicine) {
                        $requiredQty  = $prescription->quantity;
                        $currentStock = $medicine->quntity;
                        if ($currentStock < $requiredQty) {
                            $medicine->quntity     = 0;
                            $medicine->stock_value = 0;
                            $adjustedMedicines[]   = [
                                'name'               => $medicine->name,
                                'available_quantity' => $currentStock,
                                'required_quantity'  => $requiredQty,
                                'adjusted_to'        => 0,
                            ];
                        } else {
                            $medicine->quntity -= $requiredQty;
                            $medicine->stock_value = $medicine->quntity * $medicine->selling_price;
                        }
                        $medicine->save();
                    }
                }
                if (!empty($adjustedMedicines)) {
                    return comman_custom_response([
                        'code' => 422,
                        'status' => false,
                        'message' => 'Some medicines had insufficient stock.',
                        'data' => $adjustedMedicines,
                    ], 422);
                }
            } elseif ($status == 0) {
                foreach ($prescriptions as $prescription) {
                    $medicine = Medicine::find($prescription->medicine_id);
                    if ($medicine) {
                        $medicine->quntity += $prescription->quantity;
                        $medicine->stock_value = $medicine->quntity * $medicine->selling_price;
                        $medicine->save();
                    }
                }
            }

            return comman_custom_response([
                'code' => 200,
                'status' => true,
                'message' => 'Prescription status updated successfully.',
            ], 200);
        } catch (\Throwable $e) {
            \Log::error('updatePrescriptionStatus error: ' . $e->getMessage());
            return comman_custom_response([
                'code' => 500,
                'status' => false,
                'message' => 'Something went wrong.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

public function updatePrescriptionPaymentStatus(Request $request)
{
    try {
        $encounterId = $request->input('encounter_id');
        $status      = $request->input('status');

        $patientEncounter = PatientEncounter::with('encounterPrescription.medicine')->find($encounterId);
        if (!$patientEncounter) {
            return comman_custom_response([
                'code' => 404,
                'status' => false,
                'message' => 'Encounter not found',
            ], 404);
        }

        $patientEncounter->update(['prescription_payment_status' => $status]);
        $patientEncounter->refresh();

        // Use centralized service for calculation
        $distribution = CommissionCalculationService::calculatePharmaCommissionDistribution($patientEncounter);

        if ($status == 1) {
            // Pharma commission entry
            if (!empty($distribution['pharma'])) {
                // Check if we want to enforce amount > 0 or breakdown not empty
                // mirroring backend logic which just checks if distribution exists
                 CommissionEarning::updateOrCreate(
                    [
                        'commissionable_type' => PatientEncounter::class,
                        'commissionable_id'   => $patientEncounter->id,
                        'user_type'           => 'pharma',
                    ],
                    $distribution['pharma']
                );
            } else {
                 CommissionEarning::where('commissionable_type', PatientEncounter::class)
                    ->where('commissionable_id', $patientEncounter->id)
                    ->where('user_type', 'pharma')
                    ->delete();
            }

            // Admin commission entry
            if (!empty($distribution['admin'])) {
                CommissionEarning::updateOrCreate(
                    [
                        'commissionable_type' => PatientEncounter::class,
                        'commissionable_id'   => $patientEncounter->id,
                        'user_type'           => 'admin',
                    ],
                    $distribution['admin']
                );
            }

            // Vendor commission entry
            if (!empty($distribution['vendor'])) {
                CommissionEarning::updateOrCreate(
                    [
                        'commissionable_type' => PatientEncounter::class,
                        'commissionable_id'   => $patientEncounter->id,
                        'user_type'           => 'vendor',
                    ],
                    $distribution['vendor']
                );
            }
        } else {
            CommissionEarning::where('commissionable_type', PatientEncounter::class)
                ->where('commissionable_id', $patientEncounter->id)
                ->delete();
        }

        return comman_custom_response([
            'code' => 200,
            'status' => true,
            'message' => 'Prescription payment status updated successfully.',
        ], 200);
    } catch (\Throwable $e) {
        \Log::error('updatePrescriptionPaymentStatus error: ' . $e->getMessage());
        return comman_custom_response([
            'code' => 500,
            'status' => false,
            'message' => 'Something went wrong.',
            'error' => $e->getMessage(),
        ], 500);
    }
}
}
