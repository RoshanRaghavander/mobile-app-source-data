<?php

if (!function_exists('calculateBillingItem')) {
    /**
     * Calculate billing item amounts (for use in Blade templates)
     * 
     * @param array|object $item Billing item
     * @return array
     */
    function calculateBillingItem($item)
    {
        return \Modules\Appointment\Services\BillingCalculationService::calculateItemAmounts($item);
    }
}

if (!function_exists('calculateEncounterBilling')) {
    /**
     * Calculate encounter-level billing totals (for use in Blade templates)
     * 
     * @param array $billingItems Array of billing items
     * @param array $encounterDiscount Encounter discount data
     * @param mixed $taxData Tax configuration
     * @param float $bedCharges Bed charges
     * @return array
     */
    function calculateEncounterBilling($billingItems, $encounterDiscount = [], $taxData = null, $bedCharges = 0)
    {
        return \Modules\Appointment\Services\BillingCalculationService::calculateEncounterTotals(
            $billingItems,
            $encounterDiscount,
            $taxData,
            $bedCharges
        );
    }
}

