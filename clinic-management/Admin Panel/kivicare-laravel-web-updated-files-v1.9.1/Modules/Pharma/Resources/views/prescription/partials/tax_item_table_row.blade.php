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
@endphp

<tr>
    <td style="padding:12px 30px; text-align: start;"></td>
    <td style="padding:12px 30px; text-align: end;"></td>
    <td style="padding:12px 30px; text-align: end;"></td>
    <td style="padding:12px 30px; text-align: start; color: #6B6B6B;">
        {{ $taxTitle }}
        ({{ $currencySymbol }}{{ $taxValue }}{{ $taxType === 'percent' ? '%' : '' }})
    </td>
    <td style="padding:12px 30px; text-align: end; color: #1C1F34;">
        {{ $amount }}
    </td>
</tr>

