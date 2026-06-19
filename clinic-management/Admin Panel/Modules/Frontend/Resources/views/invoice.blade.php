<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.invoice_id') }}</title>
    <style>
        /* Add CSS styles here */
        .custom-table {
            border-collapse: collapse;
            width: 100%;
        }

        .custom-table th,
        .custom-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .custom-table thead {
            background-color: #f0f0f0;
        }

        .text-capitalize {
            text-transform: capitalize;
        }

        .text-right {
            text-align: right;
        }

        .badge {
            font-size: 12px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 10px;
        }

        .badge-success {
            background-color: #5cb85c;
            color: #fff;
        }

        .badge-danger {
            background-color: #d9534f;
            color: #fff;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .d-flex {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .btn {
            padding: 6px 12px;
            font-size: 14px;
            line-height: 1.42857143;
            border-radius: 4px;
        }

        .btn-sm {
            padding: 4px 8px;
            font-size: 12px;
            line-height: 1.5;
            border-radius: 3px;
        }

        .btn-primary {
            background-color: #337ab7;
            color: #fff;
            border-color: #2e6da4;
        }

        .text-info {
            color: #31708f;
        }

        .fs-4 {
            font-size: 1.25rem;
        }
        body {
            font-family: 'DejaVu Sans', 'Arial Unicode MS', sans-serif;
        }
    </style>
</head>

<body style="font-size: 16px; color: #000;">
    <b-row>
        <b-col sm="12">
            <div id="bill">
                @foreach($data as $info)

                <div class="row">
                    <div class="col-md-6">
                        <h2 class="mb-0">{{ $info['cliniccenter']['name'] ?? '--' }}</h2>
                        <h3 class="mb-0 font-weight-bold">{{ __('messages.invoice_id') }} <span class="text-primary">#{{ $info['id'] ?? '--' }}</span></h3>
                        @php
                        $setting = App\Models\Setting::where('name', 'date_formate')->first();
                        $dateformate = $setting ? $setting->val : 'Y-m-d';
                        $setting = App\Models\Setting::where('name', 'time_formate')->first();
                        $timeformate = $setting ? $setting->val : 'h:i A';
                        $timezone = setting('default_time_zone') ?? 'UTC';
                        
                        $createdDate = '--';
                        $createdTime = '--';
                        
                        if (!empty($info['appointment_date'])) {
                            $createdDate = \Carbon\Carbon::parse($info['appointment_date'], 'UTC')->setTimezone($timezone)->format($dateformate);
                        }
                        
                        if (!empty($info['start_date_time'])) {
                            $datetime = \Carbon\Carbon::parse($info['start_date_time'], 'UTC');
                            $createdTime = $datetime->setTimezone($timezone)->format($timeformate);
                        } elseif (!empty($info['appointment_time']) && !empty($info['appointment_date'])) {
                            $dateOnly = \Carbon\Carbon::parse($info['appointment_date'])->format('Y-m-d');
                            $datetime = \Carbon\Carbon::parse($dateOnly . ' ' . $info['appointment_time'], 'UTC');
                            $createdTime = $datetime->setTimezone($timezone)->format($timeformate);
                        }
                        @endphp
                        <h4 class="mb-0">
                            <span class="font-weight-bold"> {{ __('messages.appointment_at') }}: </span> {{ $createdDate }}
                        </h4>
                        <h4 class="mb-0">
                            <span class="font-weight-bold"> {{ __('messages.appointment_time') }}: </span> {{ $createdTime }}
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                        <p class="mb-0">{{ $info['cliniccenter']['address'] ?? '--' }}</p>
                        <p class="mb-0">{{ $info['cliniccenter']['email'] ?? '--' }}</p>
                        <p class="mb-0 mt-2">
                            {{ __('messages.payment_status') }}
                            @if($info['appointmenttransaction']['payment_status'] == 1)
                            <span class="badge badge-success">{{ __('messages.paid') }}</span>
                            @else
                            <span class="badge badge-danger">{{ __('messages.unpaid') }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                <hr class="my-3" />
                <div class="row">
                    <div class="col-md-12">
                        <h3>{{ __('messages.patient_detail') }}</h3>
                    </div>
                    <div class="col-md-12">
                        <table class="table table-sm custom-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>{{ __('messages.patient_name') }}</th>
                                    <th>{{ __('messages.patient_gender') }}</th>
                                    <th>{{ __('messages.patient_dob') }}</th>
                                </tr>
                            </thead>
                            <tbody class="text-capitalize">
                                <tr>
                                    <td>{{ $info['user']['first_name'] .''.$info['user']['last_name'] ?? '--' }}</td>
                                    <td>{{ $info['user']['gender'] ?? '--' }}</td>
                                    @if($info['user']['date_of_birth'] !== null)
                                    <td>{{ date($dateformate, strtotime($info['user']['date_of_birth']))  ?? '--'  }}</td>
                                    @else
                                    <td>-</td>
                                    @endif
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <hr class="my-3" />
                @if(isset($info['patient_encounter']))
                <div class="row">
                    <div class="col-md-12">
                        <h3>{{ __('messages.service') }}</h3>
                    </div>
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table custom-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th>{{ __('messages.sr_no') }}</th>
                                        <th>{{ __('messages.item_name') }}</th>
                                        <th style="text-align: right;">{{ __('messages.price') }}</th>
                                        @php
                                            // Check if any billing item has discount to show the field dynamically
                                            $showDiscount = false;
                                            $billingItems = $info['patient_encounter']['billingrecord']['billing_item'] ?? [];
                                            if (!empty($billingItems)) {
                                                foreach ($billingItems as $billingItemCheck) {
                                                    $checkDiscountValue = $billingItemCheck['discount_value'] ?? 0;
                                                    $checkItemId = $billingItemCheck['item_id'] ?? null;
                                                    
                                                    if (empty($checkDiscountValue) || $checkDiscountValue == 0) {
                                                        if (!empty($checkItemId)) {
                                                            $checkService = \Modules\Clinic\Models\ClinicsService::where('id', $checkItemId)->first();
                                                            if ($checkService && !empty($checkService->discount_value) && $checkService->discount_value > 0) {
                                                                $checkDiscountValue = $checkService->discount_value;
                                                            }
                                                        }
                                                    }
                                                    
                                                    if (!empty($checkDiscountValue) && $checkDiscountValue > 0) {
                                                        $showDiscount = true;
                                                        break;
                                                    }
                                                }
                                            }
                                        @endphp
                                        @if($showDiscount)
                                            <th style="text-align: right;">{{ __('service.discount') }}</th>
                                        @endif
                                        <th style="text-align: right;">{{ __('service.inclusive_tax') }}</th>
                                        <th style="text-align: right;">{{ __('messages.total') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="service-list-body">
                                    @php 
                                        $index = 1;
                                        $totalItems = count($billingItems);
                                        $showViewMore = $totalItems > 2;
                                    @endphp
                                    @foreach ($billingItems as $billingItem)
                                        @php
                                            $itemCalc = \Modules\Appointment\Services\BillingCalculationService::calculateItemAmounts($billingItem);
                                            $discountAmount = $itemCalc['discount_amount'];
                                            $discountValue = $billingItem['discount_value'] ?? 0;
                                            $discountType = $billingItem['discount_type'] ?? null;
                                            
                                            if (empty($discountValue) || $discountValue == 0) {
                                                $itemId = $billingItem['item_id'] ?? null;
                                                if (!empty($itemId)) {
                                                    $service = \Modules\Clinic\Models\ClinicsService::where('id', $itemId)->first();
                                                    if ($service && !empty($service->discount_value) && $service->discount_value > 0) {
                                                        $discountValue = $service->discount_value;
                                                        $discountType = $service->discount_type ?? 'percentage';
                                                    }
                                                }
                                            }
                                            
                                            $discount_display = '--';
                                            if ($discountAmount > 0 && !empty($discountValue)) {
                                                if (($discountType ?? 'percentage') == 'percentage') {
                                                    $discount_display = '(' . $discountValue . '%)';
                                                } else {
                                                    $discount_display = '(' . Currency::format($discountValue) . ')';
                                                }
                                            }
                                        @endphp
                                    <tr class="service-item" @if($index > 2 && $showViewMore) style="display: none;" @endif>
                                        <td>{{ $index }}</td>
                                        <td>{{ $billingItem['clinicservice']['name'] ?? '--' }}</td>
                                        <td style="text-align: right;">{{ Currency::format($billingItem['service_amount']) ?? '--' }}</td>
                                        @if($showDiscount)
                                            <td style="text-align: right;">{{ $discount_display }}</td>
                                        @endif
                                        <td style="text-align: right;">{{ Currency::format($billingItem['inclusive_tax_amount']) ?? '--' }}</td>
                                        <td style="text-align: right;">{{ Currency::format($billingItem['total_amount']) ?? '--' }}</td>
                                    </tr>
                                    @php $index++ @endphp
                                    @endforeach
                                </tbody>
                                @if($showViewMore)
                                <tfoot>
                                    <tr>
                                        <td colspan="{{ 3 + ($showDiscount ? 1 : 0) + 2 }}" style="text-align: center; padding: 15px;">
                                            <button type="button" class="btn btn-sm btn-primary" id="view-more-services" onclick="toggleServices()">
                                                <span id="view-more-text">View More ({{ $totalItems - 2 }} more)</span>
                                            </button>
                                        </td>
                                    </tr>
                                </tfoot>
                                @endif
                                @if($info['clinicservice'] == null)
                                <tbody>
                                    <tr>
                                        <td colspan="{{ 3 + ($showDiscount ? 1 : 0) + 2 }}">
                                            <h4 class="text-primary mb-0">{{ __('messages.no_record_found') }}</h4>
                                        </td>
                                    </tr>
                                </tbody>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
                @endif


                @php
                    // Get bed allocations for this appointment
                    $currentBedAllocations = collect();
                    if (isset($info['patient_encounter']['id']) && isset($bedAllocationsByEncounter[$info['patient_encounter']['id']])) {
                        $currentBedAllocations = $bedAllocationsByEncounter[$info['patient_encounter']['id']];
                    } elseif (isset($info['user_id']) && isset($bedAllocationsByEncounter['patient_' . $info['user_id']])) {
                        // Fallback to patient_id key
                        $currentBedAllocations = $bedAllocationsByEncounter['patient_' . $info['user_id']];
                    }
                @endphp
                @if ($currentBedAllocations->isNotEmpty())
                <div class="row">
                    <div class="col-md-12">
                        <h3>{{ __('messages.bed_allocation') }}</h3>
                    </div>
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table custom-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th>{{ __('messages.patient_name') }}</th>
                                        <th>{{ __('messages.bed_type') }}</th>
                                        <th>{{ __('messages.room') }} / {{ __('messages.bed') }}</th>
                                        <th>{{ __('messages.assign_date') }}</th>
                                        <th>{{ __('messages.discharge_date') }}</th>
                                        <th style="text-align: right;">{{ __('messages.bed_price') }}</th>
                                        <th style="text-align: right;">{{ __('messages.Total_charge') }}</th>
                                        <th>{{ __('messages.payment_status') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($currentBedAllocations as $allocation)
                                        @php
                                            $allocationData = is_array($allocation) ? $allocation : $allocation->toArray();
                                            $assignDate = $allocationData['assign_date'] ?? null;
                                            $dischargeDate = $allocationData['discharge_date'] ?? null;
                                            
                                            // Calculate days
                                            if ($assignDate && $dischargeDate) {
                                                $days = \Carbon\Carbon::parse($assignDate)->diffInDays(\Carbon\Carbon::parse($dischargeDate));
                                                $days = $days > 0 ? $days : 1;
                                            } else {
                                                $days = 1;
                                            }
                                            
                                            // Get patient name
                                            $patient = $allocationData['patient'] ?? null;
                                            $patientName = '--';
                                            if ($patient) {
                                                if (is_array($patient)) {
                                                    $patientName = $patient['full_name'] ?? ($patient['first_name'] ?? '') . ' ' . ($patient['last_name'] ?? '');
                                                } else {
                                                    $patientName = $patient->full_name ?? ($patient->first_name ?? '') . ' ' . ($patient->last_name ?? '');
                                                }
                                            }
                                            
                                            // Get bed type
                                            $bedType = $allocationData['bed_type'] ?? $allocationData['bedType'] ?? null;
                                            $bedTypeName = '--';
                                            if ($bedType) {
                                                if (is_array($bedType)) {
                                                    $bedTypeName = $bedType['type'] ?? $bedType['name'] ?? '--';
                                                } else {
                                                    $bedTypeName = $bedType->type ?? $bedType->name ?? '--';
                                                }
                                            }
                                            
                                            // Also try to get from bedMaster->bedType if bedType is not directly available
                                            if ($bedTypeName == '--') {
                                                $bedMaster = $allocationData['bed_master'] ?? $allocationData['bedMaster'] ?? null;
                                                if ($bedMaster) {
                                                    $bedMasterBedType = is_array($bedMaster) ? ($bedMaster['bed_type'] ?? $bedMaster['bedType'] ?? null) : ($bedMaster->bedType ?? null);
                                                    if ($bedMasterBedType) {
                                                        if (is_array($bedMasterBedType)) {
                                                            $bedTypeName = $bedMasterBedType['type'] ?? $bedMasterBedType['name'] ?? '--';
                                                        } else {
                                                            $bedTypeName = $bedMasterBedType->type ?? $bedMasterBedType->name ?? '--';
                                                        }
                                                    }
                                                }
                                            }
                                            
                                            // Get bed master
                                            $bedMaster = $allocationData['bed_master'] ?? $allocationData['bedMaster'] ?? null;
                                            $bedName = '--';
                                            $bedCharges = 0;
                                            if ($bedMaster) {
                                                if (is_array($bedMaster)) {
                                                    $bedName = $bedMaster['bed'] ?? '--';
                                                    $bedCharges = $bedMaster['charges'] ?? 0;
                                                } else {
                                                    $bedName = $bedMaster->bed ?? '--';
                                                    $bedCharges = $bedMaster->charges ?? 0;
                                                }
                                            }
                                            
                                            // Get charge
                                            $charge = $allocationData['charge'] ?? 0;
                                            
                                            // Payment status - match bed_allocation_table logic: if appointment payment is paid OR bed_payment_status is paid, show as Paid
                                            $bedPaymentStatus = $allocationData['bed_payment_status'] ?? 0;
                                            
                                            // Get appointment payment status from the info array (same appointment being processed)
                                            $appointmentPaymentStatus = $info['appointmenttransaction']['payment_status'] ?? 0;
                                            
                                            // If appointment payment is paid OR bed payment status is paid, show as Paid
                                            if ($appointmentPaymentStatus == 1 || $bedPaymentStatus == 1) {
                                                $paymentStatusText = __('messages.paid');
                                            } else {
                                                $paymentStatusText = __('messages.unpaid');
                                            }
                    @endphp
                                        <tr>
                                            <td>{{ $patientName }}</td>
                                            <td>{{ $bedTypeName }}</td>
                                            <td>{{ $bedName }}</td>
                                            <td>
                                                @if($assignDate)
                                                    @php
                                                        $timezone = setting('default_time_zone') ?? 'UTC';
                                                        echo \Carbon\Carbon::parse($assignDate)->setTimezone($timezone)->format('Y-m-d');
                                                    @endphp
                                                @else
                                                    --
                                                @endif
                                            </td>
                                            <td>
                                                @if($dischargeDate)
                                                    @php
                                                        $timezone = setting('default_time_zone') ?? 'UTC';
                                                        echo \Carbon\Carbon::parse($dischargeDate)->setTimezone($timezone)->format('Y-m-d');
                                                    @endphp
                                                @else
                                                    --
                                                @endif
                                            </td>
                                            <td style="text-align: right;">{{ $bedCharges ? Currency::format($bedCharges) . ' * ' . $days : '--' }}</td>
                                            <td style="text-align: right;">{{ $charge ? Currency::format($charge) : '--' }}</td>
                                            <td>{{ $paymentStatusText }}</td>
                                        </tr>
                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <hr class="my-3" />
                @endif

                @php
                    $transaction = $info['appointmenttransaction'] ?? null;
                    $billingRecord = null;
                    if (isset($info['patient_encounter']['billingrecord'])) {
                        $billingRecord = $info['patient_encounter']['billingrecord'];
                        $transaction = $billingRecord;
                    }
                    
                    $totalServiceAmount = 0;
                    $totalServiceDiscount = 0;
                    $hasInclusiveTax = false;
                    
                    if (isset($info['patient_encounter']['billingrecord']['billing_item'])) {
                        foreach ($info['patient_encounter']['billingrecord']['billing_item'] as $item) {
                            $itemCalc = \Modules\Appointment\Services\BillingCalculationService::calculateItemAmounts($item);
                            $totalServiceAmount += $itemCalc['amount_with_inclusive_tax'];
                            $totalServiceDiscount += $itemCalc['discount_amount'];
                            if ($itemCalc['inclusive_tax'] > 0) {
                                $hasInclusiveTax = true;
                            }
                        }
                    } else {
                        $totalServiceAmount = $info['service_price'] ?? 0;
                        if (isset($info['appointmenttransaction']['inclusive_tax_price']) && $info['appointmenttransaction']['inclusive_tax_price'] > 0) {
                            $totalServiceAmount += $info['appointmenttransaction']['inclusive_tax_price'];
                            $hasInclusiveTax = true;
                        }
                    }
                    
                    // Store original service amount for calculations
                    $originalServiceAmount = $totalServiceAmount;
                    $serviceAmountAfterItemDiscount = $totalServiceAmount - $totalServiceDiscount;
                    $encounter_discount_amount = 0;
                    
                    // Calculate encounter discount (final discount on encounter)
                    if (isset($info['patient_encounter']['billingrecord']) && ($billingRecord['final_discount'] ?? null) == 1) {
                        $discountType = $billingRecord['final_discount_type'] ?? 'percentage';
                        $discountValue = $billingRecord['final_discount_value'] ?? 0;
                        
                        if ($discountType === 'percentage') {
                            $encounter_discount_amount = ($serviceAmountAfterItemDiscount * $discountValue) / 100;
                        } else {
                            $encounter_discount_amount = $discountValue;
                        }
                        
                        // Display service amount with inclusive tax (after item discounts, encounter discount shown separately)
                        if (isset($info['patient_encounter']['billingrecord']['billing_item'])) {
                            $service_total = $serviceAmountAfterItemDiscount;
                        } else {
                            $service_total = $totalServiceAmount;
                        }
                    } elseif (isset($info['appointmenttransaction']['discount_value']) && $info['appointmenttransaction']['discount_value'] > 0) {
                        // Calculate appointment-level discount
                        $discountType = $info['appointmenttransaction']['discount_type'] ?? 'percentage';
                        $discountValue = $info['appointmenttransaction']['discount_value'];
                        
                        if ($discountType === 'percentage') {
                            $encounter_discount_amount = ($originalServiceAmount * $discountValue) / 100;
                        } else {
                            $encounter_discount_amount = $discountValue;
                        }
                        $service_total = $totalServiceAmount;
                    } else {
                        $service_total = $totalServiceAmount;
                    }

                    // Calculate tax base: service amount after item discounts, minus encounter discount
                    $amountAfterDiscount = $serviceAmountAfterItemDiscount - $encounter_discount_amount;

                    $taxData = null;
                    if ($billingRecord && isset($billingRecord['tax_data']) && $billingRecord['tax_data'] !== null) {
                        $taxData = $billingRecord['tax_data'];
                    }
                    
                    $taxDetails = getBookingTaxamount($amountAfterDiscount, $taxData);
                    $tax_amount = $taxDetails['total_tax_amount'] ?? 0;
                    $taxData = $taxDetails['tax_details'] ?? [];
                    
                    $bed_charges = 0;
                    if ($currentBedAllocations->isNotEmpty()) {
                        $bed_charges = $currentBedAllocations->sum(function($allocation) {
                            $allocationData = is_array($allocation) ? $allocation : $allocation->toArray();
                            return $allocationData['charge'] ?? 0;
                        });
                    } elseif ($billingRecord && isset($billingRecord['bed_charges'])) {
                        $bed_charges = $billingRecord['bed_charges'] ?? 0;
                    }
                    
                    $totalPayableAmount = $amountAfterDiscount + $tax_amount;
                    $final_total = $totalPayableAmount + $bed_charges;
                @endphp

                @if(!empty($taxData) && $tax_amount > 0)
                @php
                $totalTax = $tax_amount;
                @endphp

                <div class="row">
                    <div class="col-md-12">
                        <h3>{{ __('report.lbl_tax_details') }}</h3>
                    </div>
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table custom-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th colspan="3">{{ __('messages.sr_no') }}</th>
                                       
                                        <th colspan="3">{{ __('messages.tax_name') }}</th>
                                        
                                        <th colspan="2">
                                            <div class="text-right">
                                                {{ __('messages.charges') }}
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                @php 
                                    $index = 1;
                                @endphp
                                @foreach($taxData as $taxPercentage)
                                @php
                                $taxItem = is_array($taxPercentage) ? $taxPercentage : (is_object($taxPercentage) ? (array)$taxPercentage : []);
                                $taxTitle = $taxItem['title'] ?? $taxItem['tax_name'] ?? $taxItem['name'] ?? 'Tax';
                                $taxValue = $taxItem['value'] ?? $taxItem['tax_value'] ?? $taxItem['percent'] ?? 0;
                                $taxType = $taxItem['type'] ?? 'percentage';
                                $tax_item_amount = $taxItem['tax_amount'] ?? 0;
                                
                                if ($tax_item_amount == 0) {
                                    if ($taxType == 'fixed') {
                                        $tax_item_amount = $taxValue;
                                    } else {
                                        $tax_item_amount = ($amountAfterDiscount * $taxValue) / 100;
                                    }
                                }
                                
                                $shouldDisplay = isset($taxItem['status']) ? ($taxItem['status'] == 1) : true;
                                @endphp
                                @if($shouldDisplay)
                                <tbody>
                                    <tr>
                                        <td colspan="3">{{ $index }}</td>

                                        <td colspan="3">
                                            @if($taxType == 'fixed')
                                            {{ $taxTitle }} ({{ Currency::format($taxValue) ?? '--' }})
                                            @else
                                            {{ $taxTitle }} ({{ $taxValue ?? '--' }}%)
                                            @endif
                                        </td>
                                       
                                        <td colspan="2" style="text-align: right;">
                                            {{ Currency::format($tax_item_amount) ?? '--' }}
                                        </td>
                                    </tr>
                                    @php $index++ @endphp
                                </tbody>
                                @endif
                                @endforeach
                                
                            </table>
                        </div>
                    </div>
                </div>
                @endif

                <div class="row">
                    <div class="col-md-12">
                        <h3>{{ __('report.lbl_taxes') }}</h3>
                    </div>
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table custom-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th colspan="3"> </th>
                                       
                                        <th colspan="3"> </th>
                                        
                                        <th colspan="2">
                                            <div class="text-right">
                                                {{ __('messages.charges') }}
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                
                                
                                @php
                                    // Calculate remaining amount
                                    $remaining_payable_amount = $final_total - ($info['advance_paid_amount'] ?? 0);
                                @endphp

                                <tfoot>
                                    <tr>
                                        <th colspan="6" class="text-right">
                                            {{ __('appointment.service_amount') }}
                                            @if ($hasInclusiveTax)
                                                <span class="text-danger small">({{ __('messages.lbl_with_inclusive_tax') }})</span>
                                            @endif
                                        </th>
                                        <th colspan="2" style="text-align: right;"><span>{{ Currency::format($service_total) }}</span></th>
                                    </tr>

                                    @php
                                        $discountToShow = 0;
                                        if ($encounter_discount_amount > 0) {
                                            $discountToShow = $encounter_discount_amount;
                                        } elseif ($totalServiceDiscount > 0) {
                                            $discountToShow = $totalServiceDiscount;
                                        }
                                    @endphp
                                    @if ($discountToShow > 0)
                                    <tr>
                                        <th colspan="6" class="text-right">{{ __('appointment.discount_amount') }}</th>
                                        <th colspan="2" style="text-align: right;">{{ Currency::format($discountToShow) ?? '--' }}</th>
                                    </tr>
                                    @endif

                                    @if ($tax_amount > 0)
                                    <tr>
                                        <th colspan="6" class="text-right">{{ __('appointment.tax') }}</th>
                                        <th colspan="2" style="text-align: right;"><span>{{ Currency::format($tax_amount) }}</span></th>
                                    </tr>
                                    @endif

                                    <tr>
                                        <th colspan="6" class="text-right">{{ __('appointment.total_payable_amount') }}</th>
                                        <th colspan="2" style="text-align: right;"><span>{{ Currency::format($totalPayableAmount) ?? '--' }}</span></th>
                                    </tr>

                                    @if ($bed_charges > 0)
                                    <tr>
                                        <th colspan="6" class="text-right">{{ __('messages.bed_price') }}</th>
                                        <th colspan="2" style="text-align: right;"><span>{{ Currency::format($bed_charges) }}</span></th>
                                    </tr>
                                    @endif

                                    <tr>
                                        <th colspan="6" class="text-right"><strong>{{ __('messages.grand_total') }}</strong></th>
                                        <th colspan="2" style="text-align: right;"><strong>{{ Currency::format($final_total) ?? '--' }}</strong></th>
                                    </tr>

                                    @if(isset($info['appointmenttransaction']['advance_payment_status']) && $info['appointmenttransaction']['advance_payment_status'] == 1)
                                        <tr>  
                                            <th colspan="6" class="text-right">{{ __('service.advance_payment_amount') }}({{ $info['advance_payment_amount'] ?? 0 }}%)</th>
                                            <th colspan="2" style="text-align: right;">{{ Currency::format($info['advance_paid_amount'] ?? 0) ?? '--' }}</th>
                                        </tr>
                                    @endif

                                    @if(
                                        isset($info['appointmenttransaction']['advance_payment_status']) &&
                                        $info['appointmenttransaction']['advance_payment_status'] == 1
                                    )
                                        @if(isset($info['appointmenttransaction']['payment_status']) && $info['appointmenttransaction']['payment_status'] == 1)
                                            <tr>  
                                                <th colspan="6" class="text-right">{{ __('service.remaining_amount') }} <span class="badge badge-success">{{ __('messages.paid') }}</span></th>
                                                <th colspan="2" style="text-align: right;">{{ Currency::format($remaining_payable_amount) }}</th>
                                            </tr>
                                        @else
                                            <tr>  
                                                <th colspan="6" class="text-right">{{ __('service.remaining_amount') }} <span class="badge badge-warning">{{ __('messages.pending') }}</span></th>
                                                <th colspan="2" style="text-align: right;">{{ Currency::format($remaining_payable_amount) }}</th>
                                            </tr>
                                        @endif
                                    @endif
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                @endforeach
            </div>
        </b-col>
    </b-row>
</body>

</html>