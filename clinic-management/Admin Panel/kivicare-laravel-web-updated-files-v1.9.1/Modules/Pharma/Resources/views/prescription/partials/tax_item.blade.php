@php
    $safeString = function($value) {
        return (is_array($value) || is_object($value)) ? '' : (string)$value;
    };
    
    $safeNumeric = function($value) {
        if (is_array($value) || is_object($value)) {
            return 0;
        }
        return is_numeric($value) ? (float)$value : 0;
    };
    
    $taxArray = is_array($tax) ? $tax : (is_object($tax) ? (array)$tax : []);
    
    $taxType = $safeString($taxArray['type'] ?? 'percent') ?: 'percent';
    $taxValue = $safeNumeric($taxArray['value'] ?? 0);
    $taxTitle = $safeString($taxArray['title'] ?? $taxArray['name'] ?? null) ?: __('pharma::messages.exclusive_tax');

    $amountRaw = $taxArray['amount'] ?? null;
    if (!is_array($amountRaw) && !is_object($amountRaw) && is_numeric($amountRaw)) {
        $amount = \Currency::format($amountRaw);
    } else {
        $amount = $taxType === 'percent'
            ? \Currency::format(($baseAmount * $taxValue) / 100)
            : \Currency::format($taxValue);
    }
    
    $currencySymbol = '';
    if ($taxType === 'fixed') {
        try {
            $symbol = getCurrencySymbol();
            $currencySymbol = (is_array($symbol) || is_object($symbol)) ? '' : $safeString($symbol);
        } catch (\Exception $e) {
            $currencySymbol = '';
        }
    }
    
    $wrapperClass = $wrapperClass ?? '';
@endphp

<div class="d-flex justify-content-between py-1 {{ $wrapperClass }}">
    <div>
        {{ $taxTitle }}
        ({{ $currencySymbol }}{{ $taxValue }}{{ $taxType === 'percent' ? '%' : '' }})
    </div>
    <div class="fw-semibold">
        {{ $amount }}
    </div>
</div>

