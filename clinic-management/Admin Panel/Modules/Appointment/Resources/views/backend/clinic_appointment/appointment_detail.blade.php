@extends('backend.layouts.app')

@section('title')
    {{ __($module_title) }}
@endsection
@section('content')
    <div class="row">
        <x-backend.section-header>
            <x-slot name="toolbar">
                <a href="{{ route('backend.appointments.index') }}" class="btn btn-primary ms-auto" data-type="ajax"
                    data-bs-toggle="tooltip">
                    {{ __('appointment.back') }}
                </a>
                @php
                    $id = $appointment ? $appointment->id : 0;
                    $status = $appointment ? $appointment->status : null;
                    $pay_status = $appointment ? optional($appointment->appointmenttransaction)->payment_status : 0;
                @endphp
                @if ($appointment->patientEncounter && $appointment->patientEncounter->status == 1)
                    <a href="{{ route('backend.bed-allocation.create') }}?encounter_id={{ $appointment->patientEncounter->id }}" 
                        class="btn btn-secondary ms-2" 
                        data-bs-toggle="tooltip"
                        title="{{ __('messages.bed_allocation') }}">
                        <i class="ph ph-bed me-1"></i>
                        {{ __('messages.bed_allocation') }}
                    </a>
                @endif
                @if ($pay_status == 1 && $status == 'checkout')
                    <div class="d-flex justify-content-end align-items-center ">

                        <a class="btn btn-primary"
                            href="{{ route('backend.appointments.download_invoice', ['id' => $appointment->id]) }}">
                            <i class="fa-solid fa-download"></i>
                            {{ __('appointment.lbl_download') }}
                        </a>
                    </div>
                @endif
            </x-slot>
        </x-backend.section-header>
        <div class="col-lg-12">
            <div class="card card-block card-stretch card-height">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="col-md-3">
                            <span class="d-block mb-1">{{ __('appointment.lbl_patient_name') }}</span>
                            <div class="d-flex gap-3 align-items-center">
                                <img src="{{ optional($appointment->user)->profile_image ?? default_user_avatar() }}"
                                    alt="avatar" class="avatar avatar-70 rounded-pill">
                                <div class="text-start">
                                    <h5 class="m-0">{{ optional($appointment->user)->full_name ?? default_user_name() }}
                                    </h5>
                                    <span>{{ optional($appointment->user)->email ?? '--' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <div>
                                <span class="d-block mb-2">{{ __('clinic.lbl_clinic_name') }}</span>
                                <img src="{{ optional($appointment->cliniccenter)->file_url ?? 'default_file_url()' }}"
                                    alt="avatar" class="avatar avatar-30 rounded-pill me-2">
                                <h6 class="m-0">
                                    {{ $appointment->cliniccenter ? optional($appointment->cliniccenter)->name : '--' }}
                                </h6>
                            </div>

                            <div>
                                <span class="d-block mb-2">{{ __('appointment.lbl_status') }}</span>
                                @php
                                    $statusKey = $appointment->status;
                                    $statusLabel = $statusKey ? __('appointment.' . $statusKey) : null;

                                    if ($statusLabel === 'appointment.' . $statusKey) {
                                        $statusLabel = $statusKey
                                            ? ucwords(str_replace('_', ' ', $statusKey))
                                            : '--';
                                    }
                                @endphp
                                <h6 class="m-0">
                                    {{ $statusLabel ?: '--' }}
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if ($appointment->status === 'cancelled' && $appointment->reason)
            <div class="col-lg-12">
                <div class="card card-block card-stretch card-height">
                    <div class="card-body">
                        <h5 class="mb-2">{{ __('messages.lbl_reason_for_cancellation') }}</h5>
                        <p class="mb-0">{{ $appointment->reason }}</p>
                    </div>
                </div>
            </div>
        @endif
        <div class="col-lg-12">
            <div class="card card-block card-stretch card-height">
                <div class="card-body">
                    <div class="row gy-3 mb-5">
                        <div class="col-md-3">
                            <span class="d-block mb-1">{{ __('appointment.lbl_appointment_date') }}</span>
                            <h6 class="m-0">{{ $appointment->start_date_time ? convertDate($appointment->start_date_time, 'date') : ($appointment->appointment_date ? convertDate($appointment->appointment_date, 'date') : '--') }}
                            </h6>
                        </div>
                        <div class="col-md-3">
                            <span class="d-block mb-1">{{ __('appointment.lbl_appointment_time') }}</span>
                            <h6 class="m-0">{{ __('appointment.at') }}
                                {{ $appointment->start_date_time ? convertDate($appointment->start_date_time, 'time') : ($appointment->appointment_time && $appointment->appointment_date ? convertDate($appointment->appointment_date . ' ' . $appointment->appointment_time, 'time') : '--') }}
                            </h6>
                        </div>
                        <div class="col-md-3">
                            <span class="d-block mb-1">{{ __('appointment.lbl_doctor') }}
                                {{ __('appointment.lbl_name') }}</span>

                            @if ($appointment->doctor === null)
                                <h6 class="m-0">--</h6>
                            @else
                                <div class="d-flex gap-3 align-items-center">
                                    <img src="{{ optional($appointment->doctor)->profile_image ?? default_user_avatar() }}"
                                        alt="avatar" class="avatar avatar-50 rounded-pill">
                                    <div class="text-start">
                                        <h6 class="m-0">
                                            {{ optional($appointment->doctor)->first_name . ' ' . optional($appointment->doctor)->last_name }}
                                        </h6>
                                        <span>{{ optional($appointment->doctor)->email ?? '--' }}</span>
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>

                    <div class="border-top"></div>
                    <div class="row gy-3 pt-5">
                        <div class="col-md-3">
                            <span class="d-block mb-1">{{ __('appointment.lbl_payment_status') }}</span>
                            @if (isset($appointment->appointmenttransaction->payment_status))
                                @if ($appointment->status === 'cancelled' && optional($appointment->appointmenttransaction)->payment_status == 1)
                                    <h6 class="m-0 mb-2 text-success">{{ getLocalizedPaymentStatus(3) }}</h6>
                                @elseif (optional($appointment->appointmenttransaction)->payment_status == 1)
                                    <h6 class="m-0 mb-2 text-success">{{ getLocalizedPaymentStatus(1) }}</h6>
                                @elseif($appointment->status == 'cancelled' && $appointment->advance_paid_amount != 0)
                                    <h6 class="m-0 mb-2 text-success">{{ getLocalizedPaymentStatus(3) }}</h6>
                                @elseif(optional($appointment->appointmenttransaction)->payment_status == 0 &&
                                        optional($appointment->appointmenttransaction)->advance_payment_status == 1)
                                    <h6 class="m-0 mb-2 text-success">{{ getLocalizedPaymentStatus(5) }}</h6>
                                @else
                                    <h6 class="m-0 mb-2 text-secondary">{{ getLocalizedPaymentStatus(0) }}</h6>

                                    {{--  <span class="d-block mb-1">{{ __('appointment.lbl_payment_method') }}</span>
                                    <div class="col-md-3">
                                        <h6 class="m-0  mb-2">Paid with
                                            {{ ucfirst(optional($appointment->appointmenttransaction)->transaction_type) }}
                                        </h6>
                                    </div> --}}
                                @endif
                            @else
                                <h6 class="m-0 text-danger">{{ __('appointment.failed') }}</h6>
                            @endif
                        </div>
                        @if (
                            (optional($appointment->appointmenttransaction)->payment_status == 0 ||
                                optional($appointment->appointmenttransaction)->payment_status == 1) &&
                                optional($appointment->appointmenttransaction)->advance_payment_status == 0)
                            <div class="col-md-3">
                                @if (isset($appointment->appointmenttransaction->payment_status))
                                    @php
                                        $paymentMethods = [
                                            'razor_payment_method' => 'Razorpay',
                                            'str_payment_method' => 'Stripe',
                                            'paystack_payment_method' => 'Paystack',
                                            'paypal_payment_method' => 'Paypal',
                                            'flutterwave_payment_method' => 'Flutterwave',
                                            'airtel_payment_method' => 'Airtel',
                                            'phonepay_payment_method' => 'PhonePe',
                                            'midtrans_payment_method' => 'Midtrans',
                                            'cinet_payment_method' => 'Cinet',
                                            'sadad_payment_method' => 'Sadad',
                                        ];

                                        $methodKey = optional($appointment->appointmenttransaction)->transaction_type;
                                        $methodName = $paymentMethods[$methodKey] ?? ucwords(str_replace('_', ' ', $methodKey));
                                    @endphp

                                    <span class="d-block mb-1">{{ __('appointment.lbl_payment_method') }}</span>
                                    <div>
                                        <h6 class="m-0 mb-2">{{ $methodName }}</h6>
                                    </div>
                                @endif
                            </div>
                        @endif
                        <div class="col-md-3">
                            <span class="d-block mb-1">{{ __('appointment.lbl_contact_number') }}</span>
                            <h6 class="m-0">{{ optional($appointment->user)->mobile ?? '--' }}</h6>
                        </div>
                        <div class="col-md-3">
                            <span class="d-block mb-1">{{ __('appointment.lbl_duration') }}</span>
                            <h6 class="m-0">{{ $appointment->duration ?? '--' }} {{ __('appointment.min') }}</h6>
                        </div>

                        <div class="col-md-3">
                            @if ($appointment->otherPatient)
                                <span class="d-block mb-1">{{ __('appointment.booked_for') }}</span>
                                <h6 class="m-0">
                                    <span> <img src={{ $appointment->otherPatient->profile_image }}
                                            class="img-fluid rounded-circle me-2 avatar-40" /></span>
                                    {{ $appointment->otherPatient->first_name }}
                                    {{ $appointment->otherPatient->last_name }}
                                </h6>
                            @endif
                        </div>

                        @if ($appointment->media->isNotEmpty())
                            <div class="col-md-3">
                                <span class="d-block mb-1">{{ __('appointment.lbl_medical_report') }}</span>
                                <ul>
                                    @foreach ($appointment->media as $media)
                                        <li>
                                            <a href="{{ asset($media->getUrl()) }}" target="_blank">
                                                {{ __('appointment.view_medical_report') }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @if ($appointment->appointment_extra_info != '')
            <div class="col-md-12">
                <div class="card card-block card-stretch card-height">
                    <div class="card-body">
                        <div class="flex-column">
                            <h5>{{ __('appointment.lbl_medical_history') }}</h5>
                            <span class="m-0">{{ $appointment->appointment_extra_info }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        <div class="col-lg-12">
            <div class="card card-block card-stretch card-height">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('messages.service') }}</h5>
                </div>
                <div class="card-body">
                    @if ($appointment->patientEncounter == null)
                        @php
                            $transaction = $appointment->appointmenttransaction ?? null;
                            $basePrice = $appointment->service_price ?? 0;
                            $inclusiveTax = $transaction->inclusive_tax_price ?? 0;
                            $totalPrice = $basePrice + $inclusiveTax;
                            
                            $discount = 0;
                            $discountType = 'percentage';
                            $discountValue = 0;
                            if ($transaction && $transaction->discount_value > 0) {
                                $discountType = $transaction->discount_type ?? 'percentage';
                                $discountValue = $transaction->discount_value;
                                $discount = ($discountType === 'percentage') 
                                    ? ($totalPrice * $discountValue / 100) 
                                    : $discountValue;
                            }
                            $finalPrice = $totalPrice - $discount;
                            $hasInclusiveTax = $inclusiveTax > 0;
                            $hasDiscount = $discount > 0;
                        @endphp
                        <div class="d-flex align-items-sm-center bg-body p-4 rounded flex-sm-row flex-column gap-3">
                            <div class="detail-box card m-0 rounded">
                                <img src="{{ optional($appointment->clinicservice)->file_url ?? default_file_url() }}"
                                    alt="avatar" class="avatar avatar-80 rounded-pill">
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div>
                                        <b>{{ optional($appointment->clinicservice)->name ?? '--' }}</b>
                                        @if (optional($appointment->clinicservice)->description)
                                            <div class="text-body small">{{ optional($appointment->clinicservice)->description }}</div>
                                        @endif
                                        <div class="d-flex align-items-center gap-2 mt-2 flex-wrap">
                                            @if ($hasInclusiveTax)
                                                <span class="badge bg-danger">{{ __('messages.lbl_with_inclusive_tax') }}</span>
                                            @endif
                                            @if ($hasDiscount)
                                                <span class="badge bg-success">
                                                    @if ($discountType === 'percentage')
                                                        {{ $discountValue }}% {{ __('messages.discount') }}
                                                    @else
                                                        {{ Currency::format($discountValue) }} {{ __('messages.discount') }}
                                                    @endif
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center gap-2 justify-content-end flex-wrap">
                                            @if ($hasDiscount)
                                                <div class="d-flex align-items-center gap-1">
                                                    <del class="text-body">{{ Currency::format($totalPrice) }}</del>
                                                    <h5 class="mb-0 text-primary">{{ Currency::format($finalPrice) }}</h5>
                                                </div>
                                            @else
                                                <h5 class="mb-0 text-primary">
                                                    {{ Currency::format($basePrice) }}
                                                    <span class="text-body">×</span>
                                                    <span>1</span>
                                                    <span class="mx-1">=</span>
                                                    <span>{{ Currency::format($totalPrice) }}</span>
                                                </h5>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if ($appointment->patientEncounter && optional($appointment->patientEncounter->billingrecord)->billingItem)
                        @foreach ($appointment->patientEncounter->billingrecord->billingItem as $item)
                            @php
                                $itemCalc = \Modules\Appointment\Services\BillingCalculationService::calculateItemAmounts($item);
                                $basePrice = $itemCalc['base_price'];
                                $quantity = $itemCalc['quantity'];
                                
                                $inclusiveTax = $itemCalc['inclusive_tax'];
                                $discountAmount = $itemCalc['discount_amount'];
                                $netAmount = $itemCalc['net_amount'];
                                
                                $hasInclusiveTax = $inclusiveTax > 0;
                                $hasDiscount = $discountAmount > 0;
                                
                                $discountValue = is_array($item) ? ($item['discount_value'] ?? null) : ($item->discount_value ?? null);
                                $discountType = is_array($item) ? ($item['discount_type'] ?? 'percentage') : ($item->discount_type ?? 'percentage');
                                
                                if (empty($discountValue) || $discountValue == 0) {
                                    $itemId = is_array($item) ? ($item['item_id'] ?? null) : ($item->item_id ?? null);
                                    if (!empty($itemId)) {
                                        $service = \Modules\Clinic\Models\ClinicsService::where('id', $itemId)->first();
                                        if ($service && !empty($service->discount_value) && $service->discount_value > 0) {
                                            $discountValue = $service->discount_value;
                                            $discountType = $service->discount_type ?? 'percentage';
                                        }
                                    }
                                }
                                
                                $amountWithInclusiveTax = ($basePrice * $quantity) + $inclusiveTax;
                            @endphp
                            <div class="d-flex align-items-sm-center bg-body p-4 rounded flex-sm-row flex-column gap-3">
                                <div class="detail-box card m-0 rounded">
                                    <img src="{{ optional($item->clinicservice)->file_url ?? default_file_url() }}"
                                        alt="avatar" class="avatar avatar-80 rounded-pill">
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <div>
                                            <b>{{ optional($item->clinicservice)->name }}</b>
                                            @if (optional($item->clinicservice)->description)
                                                <div class="text-body small">{{ optional($item->clinicservice)->description }}</div>
                                            @endif
                                            <div class="d-flex align-items-center gap-2 mt-2 flex-wrap">
                                                @if ($hasInclusiveTax)
                                                    <span class="badge bg-danger">{{ __('messages.lbl_with_inclusive_tax') }}</span>
                                                @endif
                                                @if ($hasDiscount)
                                                    <span class="badge bg-success">
                                                        @if ($discountType === 'percentage')
                                                            {{ $discountValue }}% {{ __('messages.discount') }}
                                                        @else
                                                            {{ Currency::format($discountValue) }} {{ __('messages.discount') }}
                                                        @endif
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <span class="d-flex align-items-center gap-2 justify-content-end flex-wrap">
                                                <span>
                                                    @if ($hasDiscount)
                                                        <del class="text-body">{{ Currency::format($amountWithInclusiveTax) }}</del>
                                                        <span class="fw-bold text-primary ms-1">{{ Currency::format($netAmount) }}</span>
                                                    @else
                                                        {{ Currency::format($basePrice) }}
                                                        <span class="text-body">×</span>
                                                        <span>{{ $quantity }}</span>
                                                        <span class="mx-1">=</span>
                                                        <span class="fw-bold text-primary">{{ Currency::format($netAmount) }}</span>
                                                    @endif
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
            
            @if (isset($bedAllocations) && $bedAllocations->isNotEmpty())
                <div class="row gy-3 mt-4">
                    <div class="col-sm-12">
                        <h5 class="mb-3">Bed Allocation</h5>
                        <div class="card">
                            <div class="card-body">
                                @include('appointment::backend.patient_encounter.component.bed_allocation_table', [
                                    'data' => $appointment->patientEncounter->billingrecord ?? ($appointment->patientEncounter ?? ['status' => 1]),
                                    'bedAllocations' => $bedAllocations ?? collect(),
                                    'hideActions' => true
                                ])
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @php
            /*
            ================================================================================
            APPOINTMENT BILLING CALCULATION SYSTEM
            ================================================================================
            */
            
            // ============================================================================
            // STEP 1: DEFINE PAYMENT METHODS (Single source of truth)
            // ============================================================================
            $paymentMethods = [
                'razor_payment_method' => 'Razorpay',
                'str_payment_method' => 'Stripe',
                'paystack_payment_method' => 'Paystack',
                'paypal_payment_method' => 'Paypal',
                'flutterwave_payment_method' => 'Flutterwave',
                'airtel_payment_method' => 'Airtel',
                'phonepay_payment_method' => 'PhonePe',
                'midtrans_payment_method' => 'Midtrans',
                'cinet_payment_method' => 'Cinet',
                'sadad_payment_method' => 'Sadad',
            ];
            
            $serviceTotal = 0;
            $discount = 0;
            $exclusiveTax = 0;
            $totalPayable = 0;
            $finalTotal = 0;
            
            if ($appointment->patientEncounter !== null &&
                optional($appointment->patientEncounter->billingrecord)->billingItem &&
                optional($appointment->patientEncounter->billingrecord)->billingItem->isNotEmpty()) {
            
                $billingItemsArray = [];
                foreach ($appointment->patientEncounter->billingrecord->billingItem as $item) {
                    $billingItemsArray[] = $item->toArray();
                }
                
                $transaction = optional($appointment->patientEncounter)->billingrecord;
                $encounterDiscount = [
                    'type' => $transaction->final_discount_type ?? 'percentage',
                    'value' => $transaction->final_discount_value ?? 0,
                    'status' => (isset($transaction->final_discount) && $transaction->final_discount == 1) ? 1 : 0,
                ];
                
                $bedCharges = 0;
                if ($appointment->patientEncounter !== null) {
                    $bedCharges = optional($appointment->patientEncounter->billingrecord)->bed_charges ?? 0;
                    
                    if ($bedCharges == 0 && isset($bedAllocations) && $bedAllocations->isNotEmpty()) {
                        $bedCharges = $bedAllocations->sum('charge');
                    }
                    
                    if ($bedCharges == 0 && $appointment->patientEncounter->id) {
                        $bedCharges = \Modules\Bed\Models\BedAllocation::where('encounter_id', $appointment->patientEncounter->id)
                            ->whereNull('deleted_at')
                            ->sum('charge') ?? 0;
                    }
                } elseif (isset($bedAllocations) && $bedAllocations->isNotEmpty()) {
                    $bedCharges = $bedAllocations->sum('charge');
                }
                
                $totals = \Modules\Appointment\Services\BillingCalculationService::calculateEncounterTotals(
                    $billingItemsArray,
                    $encounterDiscount,
                    $transaction->tax_data ?? null,
                    $bedCharges
                );
                
                $serviceTotal = $totals['service_total'];
                $discount = $totals['encounter_discount_amount'];
                $exclusiveTax = $totals['exclusive_tax_total'];
                $totalPayable = $totals['service_total_after_encounter_discount'] + $totals['exclusive_tax_total'];
                $finalTotal = $totals['final_total_amount'];
            } else {
                $serviceTotal = ($appointment->service_price ?? 0) + (optional($appointment->appointmenttransaction)->inclusive_tax_price ?? 0);
                
                $transaction = $appointment->appointmenttransaction ?? null;
                
                // Calculate and apply discount to match "Appointed" (After Check-in) logic
                if ($transaction && $transaction->discount_value > 0) {
                     $discountType = $transaction->discount_type ?? 'percentage';
                     $discountValue = $transaction->discount_value;
                     $directDiscountAmount = ($discountType === 'percentage') 
                        ? ($serviceTotal * $discountValue / 100) 
                        : $discountValue;
                     
                     // Subtract discount from service total directly
                     $serviceTotal = $serviceTotal - $directDiscountAmount;
                }

                $bedCharges = 0;
                if (isset($bedAllocations) && $bedAllocations->isNotEmpty()) {
                    $bedCharges = $bedAllocations->sum('charge');
                }
                
                $taxData = $transaction->tax_data ?? $transaction->tax_percentage ?? null;
                $taxDetails = getBookingTaxamount($serviceTotal, $taxData);
                $exclusiveTax = $taxDetails['total_tax_amount'] ?? 0;
                $totalPayable = $serviceTotal + $exclusiveTax;
                $finalTotal = $totalPayable + $bedCharges;
            }
            
            $remainingAmount = $finalTotal - ($appointment->advance_paid_amount ?? 0);
            @endphp
            

                    <div class="row gy-3 mt-4">
                        <div class="col-sm-12">
                            <h5 class="mb-3">{{ __('report.lbl_taxes') }}</h5>
                            <div class="card">
                                <div class="card-body">
                        @if ($transaction !== null)
                                @if ($appointment->patientEncounter !== null)
                                            <!-- Service Amount (includes base + inclusive tax) -->
                                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                                <span>{{ __('appointment.service_amount') }}</span>
                                                <span class="heading-color">{{ Currency::format($serviceTotal) ?? '--' }}</span>
                                            </div>

                                            <!-- Discount -->
                                            @if($discount > 0)
                                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                                <span>{{ __('appointment.discount_amount') }}</span>
                                                <span class="text-danger">- {{ Currency::format($discount) }}</span>
                                            </div>
                                            @endif

                                            <!-- Exclusive Tax -->
                                            @if($exclusiveTax > 0)
                                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                                <span>{{ __('appointment.tax') }}</span>
                                                <span class="heading-color">{{ Currency::format($exclusiveTax) }}</span>
                                            </div>
                                            @endif

                                            <!-- Total Payable (without bed charges) -->
                                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                                <span class="heading-color">{{ __('appointment.total_payable_amount') }}</span>
                                                <span class="text-dark">{{ Currency::format($totalPayable) }}</span>
                                            </div>
                                            <hr class="border-top border-gray">

                                            <!-- Bed Charges -->
                                            @if($bedCharges > 0)
                                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                                <span>Bed Total</span>
                                                <span class="heading-color">{{ Currency::format($bedCharges) }}</span>
                                            </div>
                                            @endif

                                            <!-- Final Total -->
                                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                                <span class="heading-color fw-bold">Final Total Amount</span>
                                                <span class="text-dark fw-bold">{{ Currency::format($finalTotal) }}</span>
                                            </div>
                                            
                                            <!-- Payment Method - Only show when encounter is closed/complete AND payment is complete -->
                                            @php
                                                $showPaymentMethod = false;
                                                $encounterClosed = false;
                                                $paymentComplete = false;
                                                
                                                if ($appointment->patientEncounter) {
                                                    // Check if encounter is closed (status = 0) or appointment is complete (checkout)
                                                    $encounterClosed = ($appointment->patientEncounter->status == 0) || ($appointment->status == 'checkout');
                                                    
                                                    // Check if payment is complete
                                                    $billingRecord = $appointment->patientEncounter->billingrecord ?? null;
                                                    if ($billingRecord && $billingRecord->payment_status == 1) {
                                                        $paymentComplete = true;
                                                    } elseif (optional(optional($appointment->patientEncounter->appointmentdetail)->appointmenttransaction)->payment_status == 1) {
                                                        $paymentComplete = true;
                                                    }
                                                    
                                                    $showPaymentMethod = $encounterClosed && $paymentComplete;
                                                }
                                            @endphp
                                            @if($showPaymentMethod && optional(optional(optional($appointment->patientEncounter)->appointmentdetail)->appointmenttransaction)->transaction_type)
                                                @php
                                                    $methodKey = optional(optional(optional($appointment->patientEncounter)->appointmentdetail)->appointmenttransaction)->transaction_type;
                                                    $methodName = $paymentMethods[$methodKey] ?? ucwords(str_replace('_', ' ', $methodKey));
                                                @endphp
                                                <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                                    <span class="fw-semibold">{{ __('appointment.lbl_payment_method') }}</span>
                                                    <span class="text-primary fw-bold">
                                                        {{ $methodName }}
                                                    </span>
                                                </div>
                                            @endif

                                        @else
                                            <!-- For direct appointments without encounter -->
                                            <!-- Service Amount (includes base + inclusive tax) -->
                                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                                <span>{{ __('appointment.service_amount') }}</span>
                                                <span class="heading-color">{{ Currency::format($serviceTotal) }}</span>
                                            </div>

                                            <!-- Discount -->
                                            @if($discount > 0)
                                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                                <span>{{ __('appointment.discount_amount') }}</span>
                                                <span class="text-danger">- {{ Currency::format($discount) }}</span>
                                            </div>
                                            @endif

                                            <!-- Exclusive Tax -->
                                            @if($exclusiveTax > 0)
                                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                                <span>{{ __('appointment.tax') }}</span>
                                                <span class="heading-color">{{ Currency::format($exclusiveTax) }}</span>
                                            </div>
                                            @endif

                                            <!-- Total Payable (without bed charges) -->
                                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                                <span class="heading-color">{{ __('appointment.total_payable_amount') }}</span>
                                                <span class="text-dark">{{ Currency::format($totalPayable) }}</span>
                                            </div>
                                            <hr class="border-top border-gray">

                                            <!-- Bed Charges -->
                                            @if($bedCharges > 0)
                                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                                <span>Bed Total</span>
                                                <span class="heading-color">{{ Currency::format($bedCharges) }}</span>
                                            </div>
                                            @endif

                                            <!-- Final Total -->
                                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                                <span class="heading-color fw-bold">Final Total Amount</span>
                                                <span class="text-dark fw-bold">{{ Currency::format($finalTotal) }}</span>
                                            </div>
                                        @endif
                                    @else
                                        <!-- For appointments without transaction -->
                                        <!-- Service Amount -->
                                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                            <span>{{ __('appointment.service_amount') }}</span>
                                            <span class="heading-color">{{ Currency::format($serviceTotal) }}</span>
                                        </div>

                                        <!-- Discount -->
                                        @if($discount > 0)
                                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                            <span>{{ __('appointment.discount_amount') }}</span>
                                            <span class="text-danger">- {{ Currency::format($discount) }}</span>
                                        </div>
                                        @endif

                                        <!-- Exclusive Tax -->
                                        @if($exclusiveTax > 0)
                                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                            <span>{{ __('appointment.tax') }}</span>
                                            <span class="heading-color">{{ Currency::format($exclusiveTax) }}</span>
                                        </div>
                                        @endif

                                        <!-- Total Payable (without bed charges) -->
                                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                            <span class="heading-color">{{ __('appointment.total_payable_amount') }}</span>
                                            <span class="text-dark">{{ Currency::format($totalPayable) }}</span>
                                        </div>
                                        <hr class="border-top border-gray">

                                        <!-- Bed Charges -->
                                        @if($bedCharges > 0)
                                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                            <span>Bed Total</span>
                                            <span class="heading-color">{{ Currency::format($bedCharges) }}</span>
                                        </div>
                                        @endif

                                        <!-- Final Total -->
                                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                            <span class="heading-color fw-bold">Final Total Amount</span>
                                            <span class="text-dark fw-bold">{{ Currency::format($finalTotal) }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                        @if($appointment->cancellation_charge_amount != null)
                        <ul class="list-unstyled pt-4 mb-0">
                            <li class="d-flex align-items-center justify-content-between pb-2 mb-2">
                                <span>
                                    {{ __('service.remaining_amount') }}
                                    <span class="text-capitalize badge bg-success p-2">{{ __('appointment.paid') }}</span>
                                </span>
                                <span class="text-dark">{{ Currency::format($remainingAmount) }}</span>
                            </li>
                        </ul>
                        @endif

                        @if ($appointment->cancellation_charge_amount != null)
                        <ul class="list-unstyled pt-4 mb-0">
                            <li class="d-flex align-items-start justify-content-between pb-2 mb-2">
                                <div class="w-100">
                                    <span>
                                        {{ __('messages.cancellation_fee') }}
                                        @if ($appointment->cancellation_type === 'fixed')
                                            ({{ Currency::format($appointment->cancellation_charge) }})
                                        @elseif($appointment->cancellation_type === 'percentage')
                                            ({{ $appointment->cancellation_charge }}%)
                                        @endif
                                    </span>

                                    @if (optional($appointment->appointmenttransaction)->advance_payment_status == 1 && $appointment->status == 'checkout')
                                        <div class="d-flex flex-wrap align-items-center justify-content-between pt-2 pb-2 mb-2">
                                            <span>
                                                {{ __('service.remaining_amount') }}
                                                <span class="text-capitalize badge bg-success p-2 ms-2">{{ __('appointment.paid') }}</span>
                                            </span>
                                            <span class="heading-color">{{ Currency::format($remainingAmount) }}</span>
                                        </div>
                                    @elseif(optional($appointment->appointmenttransaction)->advance_payment_status == 1 &&
                                        optional($appointment->appointmenttransaction)->payment_status != 1 &&
                                        $appointment->status != 'cancelled')
                                        <div class="d-flex flex-wrap align-items-center justify-content-between pt-2 pb-2 mb-2">
                                            <span>
                                                {{ __('service.remaining_amount') }}
                                                <span class="text-capitalize badge bg-warning p-2 ms-2">{{ __('appointment.pending') }}</span>
                                            </span>
                                            <span class="heading-color">{{ Currency::format($remainingAmount) }}</span>
                                        </div>
                                    @endif

                                    @php
                                        $showPaymentMethodOther = false;
                                        if ($appointment->patientEncounter) {
                                            // Check if encounter is closed or appointment is complete
                                            $encounterClosed = ($appointment->patientEncounter->status == 0) || ($appointment->status == 'checkout');
                                            
                                            // Check if payment is complete
                                            $billingRecord = $appointment->patientEncounter->billingrecord ?? null;
                                            $paymentComplete = false;
                                            if ($billingRecord && $billingRecord->payment_status == 1) {
                                                $paymentComplete = true;
                                            } elseif (optional($appointment->appointmenttransaction)->payment_status == 1) {
                                                $paymentComplete = true;
                                            }
                                            
                                            $showPaymentMethodOther = $encounterClosed && $paymentComplete;
                                        } else {
                                            // For appointments without encounter, show if payment is complete
                                            $showPaymentMethodOther = optional($appointment->appointmenttransaction)->payment_status == 1;
                                        }
                                    @endphp
                                    @if($showPaymentMethodOther && optional($appointment->appointmenttransaction)->transaction_type)
                                        @php
                                            $methodKey = optional($appointment->appointmenttransaction)->transaction_type;
                                            $methodName = $paymentMethods[$methodKey] ?? ucwords(str_replace('_', ' ', $methodKey));
                                        @endphp
                                        <div class="d-flex flex-wrap align-items-center justify-content-between pt-2 pb-2 mb-2">
                                            <span class="fw-semibold">{{ __('appointment.lbl_payment_method') }}</span>
                                            <span class="text-primary fw-bold">
                                                {{ $methodName }}
                                            </span>
                                        </div>
                                    @endif

                                    @if (
                                        $appointment->status === 'cancelled' &&
                                            ($appointment->cancellation_charge_amount != null || $appointment->advance_paid_amount > 0))
                                        @php
                                            $payment_status = optional($appointment->appointmenttransaction)->payment_status;
                                            $advance_paid_amount = $appointment->advance_paid_amount ?? 0;
                                            $total_paid = $appointment->total_amount ?? 0;
                                            $cancellation_charge_amount = $appointment->cancellation_charge_amount ?? 0;

                                            if ($payment_status == 0 || $advance_paid_amount > 0) {
                                                $refundAmount = max(0, $advance_paid_amount - $cancellation_charge_amount);
                                                $paidAmount = $advance_paid_amount;
                                            } else {
                                                $refundAmount = max(0, $total_paid - $cancellation_charge_amount);
                                                $paidAmount = $total_paid;
                                            }

                                            $methodKey = optional($appointment->appointmenttransaction)->transaction_type ?? 'cash';
                                            $paymentMethod = $paymentMethods[$methodKey] ?? ucwords(str_replace('_', ' ', $methodKey));
                                        @endphp

                                        <div class="mt-4">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h6 class="mb-0 fw-bold">{{ __('messages.refund_detail') ?? 'Refund Detail' }}</h6>
                                            </div>

                                            <div class="border rounded p-3">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h6 class="mb-0 fw-bold">
                                                        {{ __('messages.refund_of_amount', ['amount' => Currency::format($refundAmount)]) ?? 'Refund of ' . Currency::format($refundAmount) }}
                                                    </h6>
                                                    <span class="badge bg-success ms-3">{{ __('messages.refund_completed') ?? 'Refund Completed' }}</span>
                                                </div>
                                                <div class="row g-2">
                                                    <div class="col-6">
                                                        <span class="text-muted">{{ __('appointment.lbl_payment_method') }}:</span>
                                                        <span class="text-primary fw-semibold">{{ $paymentMethod }}</span>
                                                    </div>
                                                </div>

                                                <div class="mt-3">
                                                    <div class="d-flex justify-content-between py-1">
                                                        <span>{{ __('messages.price') ?? 'Price' }}:</span>
                                                        <span class="fw-semibold">{{ Currency::format($paidAmount) }}</span>
                                                    </div>

                                                    @if ($cancellation_charge_amount > 0)
                                                        <div class="d-flex justify-content-between py-1">
                                                            <span>
                                                                {{ __('messages.cancellation_fee') }}
                                                                @if ($appointment->cancellation_type === 'percentage')
                                                                    ({{ $appointment->cancellation_charge }}%)
                                                                @elseif($appointment->cancellation_type === 'fixed')
                                                                    ({{ Currency::format($appointment->cancellation_charge) }})
                                                                @endif
                                                                :
                                                            </span>
                                                            <span class="fw-semibold">{{ Currency::format($cancellation_charge_amount) }}</span>
                                                        </div>
                                                    @endif

                                                    <hr class="my-2">

                                                    <div class="d-flex justify-content-between py-2 bg-light rounded px-3" style="background-color: #e8f5e8 !important;">
                                                        <span class="fw-bold text-success">{{ __('service.refund_amount') ?? 'Refund Amount' }}:</span>
                                                        <span class="fw-bold text-success">{{ Currency::format($refundAmount) }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($appointment->appointmenttransaction == null && $appointment->clinicservice->is_enable_advance_payment == 1)
                                        @php
                                            $pending_amount =
                                                ($appointment->total_amount * $appointment->clinicservice->advance_payment_amount) /
                                                100;
                                        @endphp
                                        <div class="d-flex flex-wrap align-items-center justify-content-between pt-2 pb-2 mb-2">
                                            <span>{{ __('appointment.pending_advance_payment_amount') }}</span>
                                            <span class="heading-color">{{ Currency::format($pending_amount) ?? '--' }}</span>
                                        </div>
                                    @endif
                                </span>
                            </li>
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection

    @push('after-styles')
        <style>
            .detail-box {
                padding: 0.625rem 0.813rem;
            }
            .footer,
            .footer .footer-body {
                display: none !important;
            }
        </style>
        <link rel="stylesheet" href="{{ asset('vendor/datatable/datatables.min.css') }}">
    @endpush

    @push('after-scripts')
        <script src="{{ asset('vendor/datatable/datatables.min.js') }}"></script>
        <script src="{{ mix('modules/appointment/script.js') }}"></script>
        <script src="{{ asset('js/form-offcanvas/index.js') }}" defer></script>
        <script>
            function toggleTaxBreakdown(id) {
                const breakdown = document.getElementById(id);
                const icon = document.getElementById(id + '-icon');
                
                if (breakdown) {
                    if (breakdown.style.display === 'none' || breakdown.style.display === '') {
                        breakdown.style.display = 'block';
                        if (icon) {
                            icon.classList.remove('ph-caret-down');
                            icon.classList.add('ph-caret-up');
                        }
                    } else {
                        breakdown.style.display = 'none';
                        if (icon) {
                            icon.classList.remove('ph-caret-up');
                            icon.classList.add('ph-caret-down');
                        }
                    }
                }
            }
        </script>
    @endpush

