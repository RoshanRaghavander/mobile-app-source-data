<?php

namespace App\Currency;

use Modules\Currency\Models\Currency;

class CurrencyChange
{
    public $defaultCurrency;

    public $currencyList;

    public function __construct()
    {
        $this->currencyList = Currency::getAllCurrency();

        $this->defaultCurrency = $this->currencyList->where('is_primary', 1)->first();
    }

    public function getDefaultCurrency($array = false)
    {
        if ($array && isset($this->defaultCurrency)) {
            return $this->defaultCurrency->toArray() ?? [];
        }

        return $this->defaultCurrency;
    }

    // public function convert($amount, $fromCurrency, $toCurrency)
    // {
    //     // Implement your currency conversion logic here
    // }
    public function defaultSymbol()
    {
        return $this->defaultCurrency->currency_symbol ?? '';
    }

    public function format($amount)
    {
        // Handle null or empty amount
        if ($amount === null || $amount === '' || !is_numeric($amount)) {
            return '';
        }

        // Ensure amount is numeric
        $amount = (float) $amount;

        // Get currency settings with fallbacks (handle null defaultCurrency)
        $currency = $this->defaultCurrency;
        $noOfDecimal = ($currency && isset($currency->no_of_decimal)) ? $currency->no_of_decimal : 2;
        $decimalSeparator = ($currency && isset($currency->decimal_separator)) ? $currency->decimal_separator : '.';
        $thousandSeparator = ($currency && isset($currency->thousand_separator)) ? $currency->thousand_separator : ',';
        $currencyPosition = ($currency && isset($currency->currency_position)) ? $currency->currency_position : 'left';
        $currencySymbol = ($currency && isset($currency->currency_symbol)) ? $currency->currency_symbol : '$';
        
        // If it's a whole number, don't show decimals
        if (floor($amount) == $amount) {
            $noOfDecimal = 0;  
        }
        
        return formatCurrency($amount, $noOfDecimal, $decimalSeparator, $thousandSeparator, $currencyPosition, $currencySymbol);
    }
    public function getCurrencySymbol($currencyCode)
    {
        $currency = $this->currencyList->first(function ($item) use ($currencyCode) {
            return strtolower($item->currency_code) === strtolower($currencyCode);
        });

        return $currency ? $currency->currency_symbol : '';
    }
}
