<?php

namespace Modules\Appointment\Services;

use Modules\Clinic\Models\ClinicsService;

class BillingCalculationService
{
    /**
     * Calculate billing item amounts (single service/item)
     * 
     * @param array|object $item Billing item data
     * @return array
     */
    public static function calculateItemAmounts($item): array
    {
        $quantity = is_array($item) ? ($item['quantity'] ?? 1) : ($item->quantity ?? 1);
        $unitPrice = is_array($item) ? ($item['service_amount'] ?? 0) : ($item->service_amount ?? 0);
        $baseTaxAmount = is_array($item) ? ($item['inclusive_tax_amount'] ?? 0) : ($item->inclusive_tax_amount ?? 0);
        $itemId = is_array($item) ? ($item['item_id'] ?? null) : ($item->item_id ?? null);
        
        $baseTotal = $unitPrice * $quantity;
        $inclusiveTaxTotal = $baseTaxAmount * $quantity;
        
        if (!empty($itemId)) {
            $service = ClinicsService::where('id', $itemId)->first();
            
            if ($service && $service->is_inclusive_tax == 1 && !empty($service->inclusive_tax)) {
                $taxConfig = json_decode($service->inclusive_tax, true);
                
                if (is_array($taxConfig)) {
                    $unitInclusiveTax = collect($taxConfig)
                        ->filter(function ($tax) {
                            return isset($tax['status']) && $tax['status'] == 1;
                        })
                        ->sum(function ($tax) use ($unitPrice) {
                            if (($tax['type'] ?? null) === 'fixed') {
                                return $tax['value'] ?? 0;
                            } elseif (($tax['type'] ?? null) === 'percent') {
                                return ($unitPrice * ($tax['value'] ?? 0)) / 100;
                            }
                            return 0;
                        });
                    
                    $inclusiveTaxTotal = $unitInclusiveTax * $quantity;
                }
            }
        }
        
        $amountWithInclusiveTax = $baseTotal + $inclusiveTaxTotal;
        
        $discountValue = is_array($item) ? ($item['discount_value'] ?? null) : ($item->discount_value ?? null);
        $discountType = is_array($item) ? ($item['discount_type'] ?? 'percentage') : ($item->discount_type ?? 'percentage');
        $discountStatus = is_array($item) ? ($item['discount_status'] ?? null) : ($item->discount_status ?? null);
        
        if (empty($discountValue) || $discountValue == 0) {
            if (!empty($itemId)) {
                if (!isset($service)) {
                    $service = ClinicsService::where('id', $itemId)->first();
                }
                if ($service && !empty($service->discount_value) && $service->discount_value > 0) {
                    $discountValue = $service->discount_value;
                    $discountType = $service->discount_type ?? 'percentage';
                    $discountStatus = 1;
                }
            }
        }
        
        $discountAmount = 0;
        if (!empty($discountValue) && $discountValue > 0 && ($discountStatus ?? 1) == 1) {
            if ($discountType === 'percentage') {
                $discountAmount = $amountWithInclusiveTax * ($discountValue / 100);
            } else {
                $discountAmount = $discountValue * $quantity;
            }
        }
        
        $netAmount = $amountWithInclusiveTax - $discountAmount;
        
        return [
            'base_price' => (float) $unitPrice,
            'base_total' => (float) $baseTotal,
            'inclusive_tax' => (float) $inclusiveTaxTotal,
            'amount_with_inclusive_tax' => (float) $amountWithInclusiveTax,
            'discount_amount' => (float) $discountAmount,
            'net_amount' => (float) $netAmount,
            'quantity' => (int) $quantity,
        ];
    }
    
    /**
     * Calculate encounter-level totals from billing items
     * 
     * @param array $billingItems Array of billing items
     * @param array $encounterDiscount Encounter discount data ['type' => 'percentage'|'fixed', 'value' => float, 'status' => int]
     * @param mixed $taxData Exclusive tax configuration
     * @param float $bedCharges Bed allocation charges
     * @return array
     */
    public static function calculateEncounterTotals(array $billingItems, array $encounterDiscount = [], $taxData = null, float $bedCharges = 0): array
    {
        $serviceTotal = 0;
        $totalInclusiveTax = 0;
        $totalServiceDiscount = 0;
        
        foreach ($billingItems as $item) {
            $itemCalc = self::calculateItemAmounts($item);
            $serviceTotal += $itemCalc['net_amount'];
            $totalInclusiveTax += $itemCalc['inclusive_tax'];
            $totalServiceDiscount += $itemCalc['discount_amount'];
        }
        
        $encounterDiscountAmount = 0;
        if (!empty($encounterDiscount['status']) && $encounterDiscount['status'] == 1) {
            $discountType = $encounterDiscount['type'] ?? 'percentage';
            $discountValue = $encounterDiscount['value'] ?? 0;
            
            if ($discountValue > 0) {
                $encounterDiscountAmount = $discountType === 'percentage' 
                    ? $serviceTotal * ($discountValue / 100)
                    : $discountValue;
            }
        }
        
        $serviceTotalAfterEncounterDiscount = $serviceTotal - $encounterDiscountAmount;
        
        $exclusiveTaxTotal = 0;
        if ($serviceTotalAfterEncounterDiscount > 0 && $taxData) {
            $exclusiveTaxTotal = self::calculateExclusiveTax($serviceTotalAfterEncounterDiscount, $taxData);
        }
        
        $subtotal = $serviceTotalAfterEncounterDiscount;
        $totalAmount = $serviceTotalAfterEncounterDiscount + $exclusiveTaxTotal + $bedCharges;
        
        return [
            'service_total' => (float) $serviceTotal,
            'total_inclusive_tax' => (float) $totalInclusiveTax,
            'total_service_discount' => (float) $totalServiceDiscount,
            'encounter_discount_amount' => (float) $encounterDiscountAmount,
            'service_total_after_encounter_discount' => (float) $serviceTotalAfterEncounterDiscount,
            'exclusive_tax_total' => (float) $exclusiveTaxTotal,
            'bed_charges' => (float) $bedCharges,
            'subtotal' => (float) $subtotal,
            'total_amount' => (float) $totalAmount,
            'final_total_amount' => (float) $totalAmount,
        ];
    }
    
    /**
     * Calculate exclusive tax amount
     * 
     * @param float $amount Amount to calculate tax on
     * @param mixed $taxData Tax configuration (JSON string, array, or object)
     * @return float
     */
    public static function calculateExclusiveTax(float $amount, $taxData): float
    {
        if (empty($taxData)) {
            return 0;
        }
        
        if (is_string($taxData)) {
            $taxData = json_decode($taxData, true);
        }
        
        // Convert object to array recursively
        if (is_object($taxData)) {
            $taxData = json_decode(json_encode($taxData), true);
        }
        
        if (!is_array($taxData)) {
            return 0;
        }
        
        // If it's a single tax item (not an array of items), wrap it in an array
        if (isset($taxData['type']) || isset($taxData['value'])) {
            $taxData = [$taxData];
        }
        
        $totalTax = 0;
        
        foreach ($taxData as $tax) {
            // Ensure $tax is an array (convert object if needed)
            if (is_object($tax)) {
                $tax = json_decode(json_encode($tax), true);
            }
            
            if (!is_array($tax)) {
                continue;
            }
            
            if (isset($tax['status']) && $tax['status'] != 1) {
                continue;
            }
            
            $taxType = $tax['type'] ?? null;
            $taxValue = $tax['value'] ?? 0;
            
            if ($taxType === 'percent' || $taxType === 'percentage') {
                $totalTax += ($amount * $taxValue) / 100;
            } elseif ($taxType === 'fixed') {
                $totalTax += $taxValue;
            }
        }
        
        return (float) $totalTax;
    }
}

