<?php

namespace Modules\Commission\Services;

use Modules\Commission\Models\Commission;
use Modules\Commission\Models\CommissionEarning;
use App\Models\User;
use Modules\Appointment\Models\BillingRecord;
use Modules\Appointment\Models\Appointment;

class CommissionCalculationService
{
    /**
     * Calculate commission amount for an employee based on a total service amount.
     *
     * @param object $employee  The employee user model (should have 'commissionData' loaded)
     * @param float  $amount    The amount to calculate commission on
     * @return float
     */
    public static function calculateCommission($employee, float $amount): float
    {
        $commissionAmount = 0;

        if (isset($employee->commissionData) && $employee->commissionData->isNotEmpty()) {
            foreach ($employee->commissionData as $commission) {
                if ($commission->mainCommission) {
                    $commissionValue = $commission->mainCommission->commission_value;
                    $commissionType = $commission->mainCommission->commission_type;

                    if ($commissionType == 'fixed') {
                        $commissionAmount += $commissionValue;
                    } else {
                        $commissionAmount += ($commissionValue * $amount) / 100;
                    }
                }
            }
        }

        return (float) $commissionAmount;
    }

    /**
     * Calculate admin fees based on active admin commissions and total amount.
     *
     * @param \Illuminate\Support\Collection $commissions List of admin commissions
     * @param float $amount The amount to calculate fees on
     * @return float
     */
    public static function calculateAdminFees($commissions, float $amount): float
    {
        $commissionAmount = 0;

        if ($commissions->isNotEmpty()) {
            foreach ($commissions as $commission) {
                if ($commission->commission_type == 'fixed') {
                    $commissionAmount += $commission->commission_value;
                } else {
                    $commissionAmount += ($commission->commission_value * $amount) / 100;
                }
            }
        }

        return (float) $commissionAmount;
    }

    /**
     * prepare commission data for an employee (e.g. Doctor) based on a billing record.
     *
     * @param BillingRecord $billingRecord
     * @param string $status 'unpaid' or 'pending'
     * @return array
     */
    public static function prepareEmployeeCommissionData(BillingRecord $billingRecord, string $status = 'pending'): array
    {
        $doctor = $billingRecord->doctor;
        if (!$doctor) {
            return [];
        }

        // Load commission data if not loaded
        if (!$doctor->relationLoaded('commissionData')) {
            $doctor->load('commissionData.mainCommission');
        }

        // Calculate Commission Base: Final Total - Bed Charges - Exclusive Taxes
        $totalServiceAmount = $billingRecord->final_total_amount - ($billingRecord->bed_charges ?? 0) - ($billingRecord->final_tax_amount ?? 0);

        $commissionAmount = self::calculateCommission($doctor, $totalServiceAmount);

        $commissionList = $doctor->commissionData
            ->pluck('commission_id')
            ->toArray();

        $commissionListModels = Commission::whereIn('id', $commissionList)->get();

        return [
            'employee_id' => $billingRecord->doctor_id,
            'commission_amount' => $commissionAmount,
            'commission_status' => $status,
            'commissions' => $commissionListModels->isNotEmpty() ? $commissionListModels->toJson() : null,
            'payment_date' => null,
            'user_type' => 'doctor', // Defaulting to doctor, can be overridden
        ];
    }


    /**
     * Calculate and prepare strict commission distribution for Doctor, Vendor, and Admin.
     * 
     * @param BillingRecord $billingRecord
     * @param Appointment $appointment
     * @param int $paymentStatus 1 for Paid (commission status 'unpaid'), 0 for Unpaid (commission status 'pending')
     * @return array ['doctor' => [], 'vendor' => [], 'admin' => []]
     */
    /**
     * Calculate and prepare strict commission distribution for Doctor, Vendor, and Admin.
     * 
     * @param BillingRecord $billingRecord
     * @param Appointment $appointment
     * @param int $paymentStatus 1 for Paid (commission status 'unpaid'), 0 for Unpaid (commission status 'pending')
     * @return array ['doctor' => [], 'vendor' => [], 'admin' => []]
     */
    public static function calculateCommissionDistribution(BillingRecord $billingRecord, Appointment $appointment, int $paymentStatus): array
    {
        $distribution = [
            'doctor' => null,
            'vendor' => null,
            'admin' => null
        ];

        $commissionStatus = $paymentStatus == 1 ? 'unpaid' : 'pending';

        // 1. Calculate Basis: Service Revenue = Total - Bed Charges - Exclusive Tax
        $finalTotalAmount = $billingRecord->final_total_amount;
        $bedCharges = $billingRecord->bed_charges ?? 0;
        $exclusiveTax = $billingRecord->final_tax_amount ?? 0;
        $serviceAmount = $finalTotalAmount - $bedCharges - $exclusiveTax;

        // 2. Doctor Commission
        $doctorCommissionAmount = 0;
        if ($appointment->doctor_id) {
            $doctorCommissionData = self::prepareEmployeeCommissionData($billingRecord, $commissionStatus);
            if (!empty($doctorCommissionData)) {
                $doctorCommissionData['user_type'] = 'doctor';
                $distribution['doctor'] = $doctorCommissionData;
                $doctorCommissionAmount = $doctorCommissionData['commission_amount'];
            }
        }

        // 3. Identify Vendor
        $vendorId = self::identifyVendor($billingRecord, $appointment);
        $vendor = $vendorId ? User::find($vendorId) : null;

        // 4. Calculate Admin & Vendor Shares
        $shares = self::prepareVendorAdminDistribution($serviceAmount, $doctorCommissionAmount, $commissionStatus, $vendor);

        $distribution['admin'] = $shares['admin'];
        $distribution['vendor'] = $shares['vendor'];

        return $distribution;
    }

    /**
     * Helper to identify vendor from billing record or appointment.
     */
    protected static function identifyVendor(BillingRecord $billingRecord, Appointment $appointment)
    {
        $vendorId = null;

        // 1. Try from billing items
        if ($billingRecord->billingItem && $billingRecord->billingItem->count() > 0) {
            foreach ($billingRecord->billingItem as $item) {
                if ($item->service_id) {
                    $service = \Modules\Clinic\Models\ClinicsService::find($item->service_id);
                    if ($service && $service->vendor_id) {
                        $vendorId = $service->vendor_id;
                        break;
                    }
                }
            }
        }

        // 2. Try from Appointment -> Clinic
        if (!$vendorId && $appointment->clinic_id) {
            $clinic = \Modules\Clinic\Models\Clinics::find($appointment->clinic_id);
            if ($clinic && $clinic->vendor_id) {
                $vendorId = $clinic->vendor_id;
            }
        }

        return $vendorId;
    }

    /**
     * Calculate and prepare Pharma commission distribution (Pharma vs Admin).
     * 
     * @param object $patientEncounter PatientEncounter model with relations
     * @return array ['pharma' => [], 'admin' => []]
     */
    public static function calculatePharmaCommissionDistribution($patientEncounter): array
    {
        $distribution = [
            'pharma' => null,
            'admin' => null,
            'vendor' => null
        ];

        // 1. Calculate Total Profit: Σ ((Selling Price - Purchase Price) * Quantity)
        // Pharma commissions are strictly Profit-Based as per calculation.md
        $totalProfit = 0;

        if (!$patientEncounter->relationLoaded('encounterPrescription')) {
            $patientEncounter->load('encounterPrescription.medicine');
        }

        foreach ($patientEncounter->encounterPrescription as $prescription) {
            $medicine = $prescription->medicine;
            if ($medicine) {
                $sellingPrice = $medicine->selling_price ?? 0;
                $purchasePrice = $medicine->purchase_price ?? 0;
                $quantity = $prescription->quantity ?? 1;

                // Profit per item = Selling Price - Purchase Price
                $profitPerItem = $sellingPrice - $purchasePrice;
                $totalProfit += $profitPerItem * $quantity;
            }
        }

        // 2. Pharma Employee Commission (calculated on Total Profit)
        $employeeId = $patientEncounter->pharma_id ?? null;
        $commissionAmount = 0;
        $commissionBreakdown = [];

        if ($employeeId) {
            $assignedPharmaCommissionIds = \Modules\Commission\Models\EmployeeCommission::where('employee_id', $employeeId)
                ->pluck('commission_id');

            $pharmaCommissions = Commission::where('type', 'pharma_commission')
                ->where('status', 1)
                ->whereIn('id', $assignedPharmaCommissionIds)
                ->get();

            if ($pharmaCommissions->isNotEmpty()) {
                foreach ($pharmaCommissions as $commission) {
                    $amount = match ($commission->commission_type) {
                        'percentage' => ($totalProfit * $commission->commission_value) / 100,
                        'fixed' => $commission->commission_value,
                        default => 0,
                    };
                    $commissionAmount += $amount;
                    $commissionBreakdown[] = [
                        'id' => $commission->id,
                        'type' => $commission->commission_type,
                        'value' => $commission->commission_value,
                        'calculated_amount' => $amount,
                    ];
                }

                $distribution['pharma'] = [
                    'user_type' => 'pharma',
                    'employee_id' => $employeeId,
                    'commission_amount' => $commissionAmount,
                    'commission_status' => 'unpaid',
                    'commissions' => json_encode($commissionBreakdown),
                ];
            }
        }

        // 3. Calculate Remaining amount after pharma commission
        $remainingAmount = max(0, $totalProfit - $commissionAmount);

        // 4. All remaining amount goes to Admin (regardless of vendor mode)
        $adminUserId = User::whereIn('user_type', ['admin', 'demo_admin'])->orderBy('id')->value('id');

        if ($adminUserId && $remainingAmount > 0) {
            $distribution['admin'] = [
                'user_type' => 'admin',
                'employee_id' => $adminUserId,
                'commission_amount' => $remainingAmount,
                'commission_status' => 'unpaid',
                'commissions' => json_encode(['note' => 'Remaining Profit after Pharma Commission']),
            ];
        }

        // Vendor gets nothing from pharma earnings
        $distribution['vendor'] = null;

        return $distribution;
    }




    /**
     * Shared logic to calculate Admin and Vendor portions.
     * 
     * Logic:
     * - Multi-Vendor: Admin gets Fee, Vendor gets Remainder.
     * - Single Vendor: Admin gets Remainder.
     * 
     * @param float $baseAmount Total available amount (Revenue or Profit)
     * @param float $employeeCommissionAmount Amount already given to primary employee
     * @param string $status Commission status ('unpaid', 'pending')
     * @param User|null $vendor Vendor user model
     * @return array ['admin' => array|null, 'vendor' => array|null]
     */
    protected static function prepareVendorAdminDistribution(float $baseAmount, float $employeeCommissionAmount, string $status, ?User $vendor = null): array
    {
        $distribution = [
            'admin' => null,
            'vendor' => null
        ];

        $isMultiVendor = function_exists('multiVendor') ? multiVendor() : 0;
        $adminUserId = User::whereIn('user_type', ['admin', 'demo_admin'])->orderBy('id')->value('id');

        if ($isMultiVendor == 1 && $vendor && $vendor->user_type == 'vendor') {
            // -- Multi-Vendor Mode --
            // 1. Admin gets Fixed/Percentage Fee from Config
            $adminCommissions = Commission::where('type', 'admin_fees')->where('status', 1)->get();
            $adminFeeAmount = self::calculateAdminFees($adminCommissions, $baseAmount);

            if ($adminUserId) {
                $distribution['admin'] = [
                    'user_type' => 'admin',
                    'employee_id' => $adminUserId,
                    'commission_amount' => $adminFeeAmount,
                    'commission_status' => $status,
                    'commissions' => $adminCommissions->isNotEmpty() ? $adminCommissions->toJson() : null,
                ];
            }

            // 2. Vendor gets Remaining Balance
            $vendorAmount = max(0, $baseAmount - $employeeCommissionAmount - $adminFeeAmount);

            $distribution['vendor'] = [
                'user_type' => 'vendor',
                'employee_id' => $vendor->id,
                'commission_amount' => $vendorAmount,
                'commission_status' => $status,
                'commissions' => json_encode(['note' => 'Remaining Profit/Revenue']),
            ];

        } else {
            // -- Single Vendor Mode --
            // Admin gets Remaining Balance
            $adminAmount = max(0, $baseAmount - $employeeCommissionAmount);

            if ($adminUserId) {
                $distribution['admin'] = [
                    'user_type' => 'admin',
                    'employee_id' => $adminUserId,
                    'commission_amount' => $adminAmount,
                    'commission_status' => $status,
                    'commissions' => json_encode(['note' => 'Remaining Profit/Revenue']),
                ];
            }
        }

        return $distribution;
    }

    /**
     * Internal helper to calculate commission from a collection of configs.
     */
    protected static function calculateCommissionFromConfig($configs, $amount)
    {
        $total = 0;
        foreach ($configs as $config) {
            if ($config->commission_type == 'fixed') {
                $total += $config->commission_value;
            } else {
                $total += ($config->commission_value * $amount) / 100;
            }
        }
        return $total;
    }

    /**
     * Calculate exclusive tax amount from test case or package exclusive_tax field.
     * 
     * @param object $testCase EncounterTestCase model
     * @param float $baseAmount Base amount to calculate tax on (price after discount)
     * @return float
     */
    protected static function calculateExclusiveTaxFromTestCase($testCase, float $baseAmount): float
    {
        $exclusiveTaxAmount = 0;
        $exclusiveTaxData = null;

        // Get exclusive tax data from test case or package
        if ($testCase->type === 'test_case') {
            if (!$testCase->relationLoaded('testCase')) {
                $testCase->load('testCase');
            }
            $item = $testCase->testCase;
            if ($item && isset($item->exclusive_tax)) {
                $exclusiveTaxData = $item->exclusive_tax;
            }
        } elseif ($testCase->type === 'package') {
            if (!$testCase->relationLoaded('package')) {
                $testCase->load('package');
            }
            $item = $testCase->package;
            if ($item && isset($item->exclusive_tax)) {
                $exclusiveTaxData = $item->exclusive_tax;
            }
        }

        // Calculate exclusive tax amount
        if (!empty($exclusiveTaxData)) {
            $taxes = is_string($exclusiveTaxData) ? json_decode($exclusiveTaxData, true) : $exclusiveTaxData;
            if (is_array($taxes)) {
                foreach ($taxes as $tax) {
                    $value = (float) ($tax['value'] ?? 0);
                    $type = $tax['type'] ?? 'percent';
                    $status = $tax['status'] ?? 1;

                    // Only calculate if tax is active
                    if ($status == 1 && $value > 0) {
                        if ($type === 'percent' || $type === 'percentage') {
                            $exclusiveTaxAmount += ($baseAmount * $value) / 100;
                        } else {
                            $exclusiveTaxAmount += $value;
                        }
                    }
                }
            }
        }

        return (float) $exclusiveTaxAmount;
    }
}
