<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Inter;
        }

        .column {
            float: left;
            width: 48%;
            padding: 0 10px;
        }

        .row {
            margin: 0 -5px;
        }

        .row:after {
            content: "";
            display: table;
            clear: both;
        }

        .card {
            padding: 16px;
            text-align: center;
            background-color: #F6F7F9;
        }

        table tr td {
            font-size: 14px;
        }

        table thead th {
            font-size: 14px;
        }

        .fs-14 {
            font-size: 14px;
        }
    </style>
</head>

<body>
    @php
    use Carbon\Carbon;
    $setting = App\Models\Setting::where('name', 'date_formate')->first();
    $dateformate = $setting ? $setting->val : 'Y-m-d';
    $setting = App\Models\Setting::where('name', 'time_formate')->first();
    $timeformate = $setting ? $setting->val : 'h:i A';
    $encounter_date = isset($data['encounter_date']) ? date($dateformate, strtotime($data['encounter_date'] ?? '--' )) : '--';

    // Safe display helper to avoid htmlspecialchars on arrays/objects
    $safe = function($value) {
        if (is_null($value)) return '-';
        if (is_string($value) || is_numeric($value)) return $value;
        if (is_bool($value)) return $value ? '1' : '0';
        if (is_array($value)) {
            // Flatten nested arrays and filter out non-scalar values
            $flattened = collect($value)->flatten()->filter(function($v) {
                return is_scalar($v) && !is_array($v);
            });
            $result = $flattened->first();
            return $result !== null ? (string)$result : '-';
        }
        if (is_object($value) && method_exists($value, '__toString')) return (string) $value;
        return '-';
    };
    @endphp
    <div>
        <div>
            <div style="float:left; width: 25%;">
                <img class="logo-mini img-fluid" src="{{ $data['logo'] }}" height="35" alt="logo">
            </div>
            <div style="float: left; width: 75%; display: inline-block;  text-align:right;">
                <p style="font-size: 14px;">Invoice Date - <span class="text-black fs-14">23/09/2024</span></p>
                <p style="font-size: 14px; margin-top: 12px; margin-bottom: 0;">Invoice ID - <span class="text-black fs-14">#456</span></p>
            </div>
        </div>
        
        <div style="clear: both;"></div>
        <div style="margin-bottom: 16px; padding-bottom: 24px; border-bottom:  1px solid #ccc;"></div>
        <div>
            <p style="color: #6C757D; margin-bottom: 16px;">Thanks, you have already completed the payment for this
                invoice</p>
        </div>
        <div style="clear: both;"></div>
        <div style="margin-bottom: 16px;">
            <div style="float: left; width: 75%; display: inline-block;">
                <h5 style="color: #1C1F34; margin: 0;">Organization information:</h5>
                <p style="color: #6C757D;  margin-top: 12px; margin-bottom: 0;">For any questions or support
                    regarding this invoice or our services, please contact us via phone or email</p>
            </div>
            <div style="float:left; width: 25%; text-align:right;">
                <span style="color: #1C1F34; margin-bottom: 12px;">{{ setting('helpline_number') }}</span>
                <p style="color: #1C1F34;  margin-top: 12px; margin-bottom: 0;">{{ setting('inquriy_email') }}</p>
            </div>
        </div>
        <div style="clear: both;"></div>
        <div>
            <h5 style="color: #1C1F34; margin-top: 0;">Payment Information:</h5>
            <div style="background: #F6F7F9; padding:8px 24px;">
                <div style="display: inline-block;">
                    <span style="color: #1C1F34;">Payment Status::</span>
                    @if ($data['prescription_payment_status'] == 1)
                    <span style="color: #219653; margin-left: 16px;">PAID</span>
                    @elseif($data['prescription_payment_status'] == 2)
                    <span style="color: #EB5757; margin-left: 16px;">FAILED</span>
                    @else
                    <span style="color: #EB5757; margin-left: 16px;">UNPAID</span>
                    @endif
                </div>
            </div>
        </div>

        <div style="padding: 16px 0;">
            <div class="row">
                <div class="column">
                    <h5 style="margin: 8px 0;">Clinic Information:</h5>
                    <div class="card" style="text-align: start;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tbody style="background: #F6F7F9;">
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34">Name:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe($data['clinic']['name'] ?? '-') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34;">Phone:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe($data['clinic']['contact_number'] ?? '-') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34;">Email:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe($data['clinic']['email'] ?? '-') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34;">Address:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe($data['clinic']['address'] ?? '-') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="column">
                    <h5 style="margin: 8px 0;">Doctor Information:</h5>
                    <div class="card">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tbody style="background: #F6F7F9;">
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34">Name:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe(trim(($data['doctor']['first_name'] ?? '').' '.($data['doctor']['last_name'] ?? ''))) }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34;">Phone:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe($data['doctor']['mobile'] ?? '-') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34;">Email:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe($data['doctor']['email'] ?? '-') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34;">Address:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe($data['doctor']['address'] ?? '-') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row" style="margin-top: 16px;">
                @if (!empty($data['pharma']))
                <div class="column">
                    <h5 style="margin: 8px 0;">Pharma Information:</h5>
                    <div class="card">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tbody style="background: #F6F7F9;">
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34; width:50%;">Name test:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe(trim(($data['pharma']['first_name'] ?? '').' '.($data['pharma']['last_name'] ?? ''))) }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34; width:50%;">Phone:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe($data['pharma']['mobile'] ?? '-') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34;">Email:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe($data['pharma']['email'] ?? '-') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34; width:50%;">Address:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe($data['pharma']['address'] ?? '-') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
                <div class="column">
                    <h5 style="margin: 8px 0;">Patient Information:</h5>
                    <div class="card">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tbody style="background: #F6F7F9;">
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34; width:50%;">Name test:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe(trim(($data['user']['first_name'] ?? '').' '.($data['user']['last_name'] ?? ''))) }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34; width:50%;">Phone:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe($data['user']['mobile'] ?? '-') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34;">Email:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe($data['user']['email'] ?? '-') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px; text-align: start; color: #1C1F34; width:50%;">Address:</td>
                                    <td style="padding:4px; text-align: start; color: #6B6B6B;">{{ $safe($data['user']['address'] ?? '-') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
        @if (checkPlugin('pharma') == 'active')
        @php
        $prescriptionsList = $data['prescriptions'];
        $prescriptions = $prescriptionsList ?? collect();
        $hasMedicine = $prescriptions
        ->filter(function ($item) {
        return !empty($item->medicine);
        })
        ->isNotEmpty();
        @endphp

        @php
        $totalMedicinePriceRaw = $data['prescriptions']->sum('total_amount');
        $inclusiveTaxes = $data['prescriptions']->isNotEmpty() && $data['prescriptions']->first()->inclusive_tax 
            ? $data['prescriptions']->first()->inclusive_tax 
            : [];
        $exclusiveTaxes = [];
        $totalTaxAmount = 0;
        $totalAmount = 0;

        $billingDetail = optional($data['prescriptions']->first()->billingDetail);

        if ($billingDetail) {
            $rawTax = $billingDetail->getAttributes()['exclusive_tax'] ?? null;
            $exclusiveTaxes = decodeIfJson($rawTax);
            
            if (!is_array($exclusiveTaxes)) {
                $exclusiveTaxes = [];
            }
            
            $cleanedTaxes = [];
            foreach ($exclusiveTaxes as $tax) {
                if (!empty($tax)) {
                    $cleanedTax = cleanTaxData($tax);
                    if (!empty($cleanedTax) && isset($cleanedTax['type'], $cleanedTax['value'], $cleanedTax['title'])) {
                        $cleanedTaxes[] = $cleanedTax;
                    }
                }
            }
            $exclusiveTaxes = $cleanedTaxes;
            
            $totalTaxAmount = $billingDetail->exclusive_tax_amount ?? 0;
            $totalAmount = $billingDetail->total_amount ?? 0;
        } else {
            $exclusiveTaxes = [];
            $totalTaxAmount = 0;
            $totalAmount = 0;
        }

        if ($totalAmount == 0 || $totalAmount < $totalMedicinePriceRaw) {
            $totalAmount = $totalMedicinePriceRaw + $totalTaxAmount;
        }

        $hasExclusiveTax = !empty($exclusiveTaxes) && is_array($exclusiveTaxes);
        @endphp

        @if ($hasMedicine)
        <table style="width: 100%; border-collapse: collapse; border: 1px solid #ccc;">
            <thead style="background: #F6F7F9;">
                <th style="padding:12px 30px; text-align: start;">{{ __('pharma::messages.medicine_name') }}</th>
                <th style="padding:12px 30px; text-align: end;">{{ __('pharma::messages.form') }}</th>
                <!-- <th style="padding:12px 30px; text-align: end;">{{ __('pharma::messages.dosage') }}</th> -->
                <th style="padding:12px 30px; text-align: end;">{{ __('pharma::messages.frequency') }}</th>
                <th style="padding:12px 30px; text-align: end;">{{ __('pharma::messages.days') }}</th>
                <!-- @if ($hasExclusiveTax)
                <th style="padding:12px 30px; text-align: end;">{{ __('pharma::messages.tax') }}</th>
                @endif -->
                <th style="padding:12px 30px; text-align: end;">{{ __('pharma::messages.price') }}</th>
            </thead>
            <tbody>
                <tr>
                    @foreach ($prescriptions as $item)
                    @if (!empty($item->medicine))
                <tr>
                    <td style="padding:12px 30px; text-align: start;">{{ $item->name ?? '--' }}</td>
                    <td style="padding:12px 30px; text-align: start;">{{ optional($item->medicine->form)->name ?? '--' }}</td>
                    <!-- <td style="padding:12px 30px; text-align: start;">{{ $item->medicine->dosage ?? '--' }}</td> -->
                    <td style="padding:12px 30px; text-align: start;">{{ $item->frequency ?? '--' }}</td>
                    <td style="padding:12px 30px; text-align: start;">{{ $item->duration ?? '--' }}</td>
                    <!-- @if ($hasExclusiveTax)
                    <td style="padding:12px 30px; text-align: start;">
                        @php
                            $itemPrice = $item->total_amount ?? 0;
                            $taxProportion = $totalMedicinePriceRaw > 0 ? ($itemPrice / $totalMedicinePriceRaw) : 0;
                            $itemTaxAmount = $totalTaxAmount * $taxProportion;
                        @endphp
                        {{ Currency::format($itemTaxAmount) }}
                    </td>
                    @endif -->
                    <td style="padding:12px 30px; text-align: start;">{{ Currency::format($item->total_amount) ?? '--' }}</td>
                </tr>
                @endif
                @endforeach
                </tr>
            </tbody>
        </table>
        @endif

        <table style="width: 100%; border-collapse: collapse; margin-top: 24px;">
            <tbody style="background: #F6F7F9;">
                <tr>
                    <td style="padding:12px 30px; text-align: start;"></td>
                    <td style="padding:12px 30px; text-align: end;"></td>
                    <td style="padding:12px 30px; text-align: end;"></td>
                    <td style="padding:12px 30px; text-align: start; color: #6B6B6B;">
                        @if (!empty($inclusiveTaxes))
                            {{ __('pharma::messages.medicine_total') }}
                        @else
                            {{ __('pharma::messages.sub_total') }}
                        @endif
                    </td>
                    <td style="padding:12px 30px; text-align: end; color: #1C1F34;">{{ Currency::format($totalMedicinePriceRaw) }}</td>
                </tr>

                @if (!empty($exclusiveTaxes) && is_array($exclusiveTaxes))
                @foreach ($exclusiveTaxes as $tax)
                    @include('pharma::prescription.partials.tax_item_table_row', ['tax' => $tax, 'baseAmount' => $totalMedicinePriceRaw])
                @endforeach
                @endif

                <tr>
                    <td style="padding:12px 30px; text-align: start;"></td>
                    <td style="padding:12px 30px; text-align: end;"></td>
                    <td style="padding:12px 30px; text-align: end;"></td>
                    <td style="padding:12px 30px; text-align: start; color: #1C1F34; border-top:1px solid #ccc;">{{ __('pharma::messages.grand_total') }}</td>
                    <td style="padding:12px 30px; text-align: end; color: #1C1F34; border-top:1px solid #ccc;">{{ Currency::format($totalAmount) }}</td>
                </tr>
            </tbody>
        </table>
        @endif

        <div class="bottom-section">
            <h4 style="margin-bottom: 8px;">Terms & Condition</h4>
            <p style="margin:8px 0; font-size: 14px;">Payment is due upon receipt. By making a booking, you agree to our service terms, including payment
                policies, warranties, and liability limitations. Cancellations within 24 hours of the service may
                incur
                a fee. Any issues with workmanship are covered under our 30-day warranty. Contact us for details at
                <a href="mailto:{{ setting('inquriy_email') }}" style="text-decoration: none; color: #5F60B9;">{{ setting('inquriy_email') }}.</a>
            </p>
        </div>
        <footer style="margin-top: 8px;">
            <div style="display: inline; vertical-align: middle; margin-right: 10px;">
                <h5 style="display: inline;">For more information:</h5>
                <a href="{{ env('APP_URL') }}" style="color: #5F60B9;">{{ setting('app_name') }}</a>
            </div>
        </footer>
    </div>
</body>

</html>