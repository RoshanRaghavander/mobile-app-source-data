 @extends('frontend::layouts.master')

@section('title', __('frontend.appointment_detail'))

@section('content')
    @include('frontend::components.section.breadcrumb')
        <div class="list-page section-spacing px-0">
            <div class="page-title" id="page_title">
                <div class="container">
                    <div class="d-flex align-items-center justify-content-md-between gap-3 flex-wrap mb-5">
                        <h6 class="font-size-18 mb-0">{{ __('frontend.appointment_detail') }}
                        </h6>
                        @php
                            $id = $appointment ? $appointment->id : 0;
                            $status = $appointment ? $appointment->status : null;
                            $pay_status = $appointment ? optional($appointment->appointmenttransaction)->payment_status : 0;
                        @endphp
                        <div class="d-flex align-items-center gap-3 flex-md-nowrap flex-wrap">
                            @if ($pay_status == 1 && $status == 'checkout')
                                <a class="btn btn-secondary" href="{{ route('download_invoice', ['id' => $appointment->id]) }}">
                                    <i class="fa-solid fa-download"></i>
                                    {{ __('frontend.lbl_download_invoice') }}
                                </a>
                            @endif
                            @if ($appointment->status == 'checkout' || $appointment->status == 'check_in')
                                @if ($appointment->patientEncounter !== null)
                                    <button data-bs-toggle="modal" data-bs-target="#encounter-details-view"
                                        class="btn btn-primary">
                                        <i class="ph ph-gauge align-middle me-2"></i>{{ __('frontend.encounter') }}
                                    </button>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="row">
                    <div class="col-lg-8">
                            @if (empty($appointment->serviceRating) &&
                                    $appointment->status == 'checkout' &&
                                    optional($appointment->appointmenttransaction)->payment_status)
                                <div class="d-flex align-items-center justify-content-between gap-5 flex-wrap mb-5 pb-3">
                                    <h6 class="font-size-18 mb-0">{{ __('frontend.havent_rated') }}
                                    </h6>
                                    <button class="btn btn-secondary d-flex gap-2 align-items-center" data-bs-toggle="modal"
                                        data-service-id="{{ optional($appointment->clinicservice)->id }}"
                                        data-doctor-id="{{ optional($appointment->doctor)->id }}"
                                        data-bs-target="#review-service">
                                        <i class="ph-fill ph-star"></i>{{ __('frontend.rate_us') }}
                                    </button>
                                </div>
                            @endif
                            <div class="section-bg payment-box rounded mb-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="font-size-14">{{ __('frontend.appointment_id') }}</span>
                                    <span class="text-primary fw-semibold">#{{ $appointment->id }}</span>
                                </div>
                            </div>

                            <div class="mt-3 pt-3">
                                <h6 class="font-size-18">{{ __('frontend.booking_detail') }}</h6>
                                <div class="section-bg payment-box rounded">
                                    <div class="row g-4">
                                        <div class="col-md-4">
                                            <span class="font-size-14">{{ __('frontend.appointment_date_time') }}</span>
                                            <p class="mb-0">
                                                <span class="mb-0 h6">{{ convertDate($appointment->start_date_time, 'date') }}</span>
                                                <span class="mx-1 text-secondary">{{ __('frontend.at') }}</span>
                                                <span class="mb-0 h6 text-uppercase">
                                                    {{ convertDate($appointment->start_date_time, 'time') }}
                                                </span>
                                            </p>
                                        </div>
                                        <div class="col-md-4">
                                            <span class="font-size-14">{{ __('frontend.service_name') }}</span>
                                            <a href="{{ route('service-details', ['id' => optional($appointment->clinicservice)->id]) }}">
                                                <h6 class="mb-0">{{ optional($appointment->clinicservice)->name ?? '-' }}</h6>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <span class="font-size-14">{{ __('frontend.doctor') }}</span>
                                            @include('frontend::components.appointment.doctor_info', ['doctor' => $appointment->doctor])
                                        </div>
                                    </div>

                                    <div class="row g-4 mt-4 pt-4 border-top">
                                        <div class="col-md-6">
                                            <span class="font-size-14">{{ __('frontend.clinic_name') }}</span>
                                            <div class="d-flex align-items-md-center flex-md-row flex-column gap-3 mt-2">
                                                <img src="{{ optional($appointment->cliniccenter)->file_url ?? default_file_url() }}"
                                                    alt="clinic" class="avatar avatar-50 rounded-pill">
                                                <div class="text-start">
                                                    <h6 class="mb-0">{{ optional($appointment->cliniccenter)->name ?? '-' }}</h6>
                                                    @if (optional($appointment->cliniccenter)->email)
                                                        <a class="text-break" href="mailto:{{ optional($appointment->cliniccenter)->email }}">
                                                            {{ optional($appointment->cliniccenter)->email }} 
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <span class="font-size-14">{{ __('frontend.booking_status') }}</span>
                                            @php
                                                $status = $appointment->status;
                                                $statusText =
                                                    $status === 'checkout'
                                                        ? 'Complete'
                                                        : \Illuminate\Support\Str::title(str_replace('_', ' ', $status));
                                                $statusClass =
                                                    $status === 'cancelled'
                                                        ? 'text-danger'
                                                        : ($status === 'pending'
                                                            ? 'text-danger'
                                                            : 'text-success');
                                            @endphp
                                            <h6 class="mb-0 {{ $statusClass }}">{{ $statusText }}</h6>
                                        </div>
                                        <div class="col-md-3">
                                            <span class="font-size-14">{{ __('frontend.payment_status') }}</span>
                                            <h6 class="mb-0">
                                                @if ($appointment->appointmenttransaction && $appointment->appointmenttransaction->payment_status)
                                                    @if ($appointment->status == 'cancelled')
                                                        @if ($appointment->advance_paid_amount > 0)
                                                            <span class="text-success">{{ __('frontend.advance_refunded') }}</span>
                                                        @else
                                                            <span class="text-warning">{{ __('frontend.payment_refunded') }}</span>
                                                        @endif
                                                    @else
                                                        @if ($appointment->appointmenttransaction->payment_method == 'cash')
                                                            <span class="text-danger">{{ __('frontend.pending') }}</span>
                                                        @else
                                                            <span class="text-success">{{ __('frontend.paid') }}</span>
                                                        @endif
                                                    @endif
                                                @elseif($advancePaid && optional($appointment->appointmenttransaction)->advance_payment_status == 1)
                                                    @if ($appointment->status == 'cancelled')
                                                        <span class="text-success">{{ __('frontend.advance_refunded') }}</span>
                                                    @else
                                                        <span class="text-success">{{ __('frontend.advance_paid') }}</span>
                                                    @endif
                                                @else
                                                    <span class="text-danger">{{ __('frontend.pending') }}</span>
                                                @endif
                                            </h6>
                                        </div>
                                    </div>

                                    <div class="row g-4 mt-4 pt-4 border-top">
                                        <div class="col-md-6">
                                            <span class="font-size-14">{{ __('frontend.booked_for') }}</span>
                                            @if ($appointment->user === null)
                                                <h6 class="m-0">-</h6>
                                            @elseif($appointment->otherPatient)
                                                <div class="d-flex gap-3 align-items-center mt-2">
                                                    <img src="{{ optional($appointment->otherPatient)->profile_image ?? default_user_avatar() }}"
                                                        alt="avatar" class="avatar avatar-50 rounded-pill">
                                                    <div class="text-start">
                                                        <h6 class="m-0">
                                                            {{ optional($appointment->otherPatient)->first_name . ' ' . optional($appointment->otherPatient)->last_name ?? '-' }}
                                                        </h6>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="d-flex gap-3 align-items-center mt-2">
                                                    <img src="{{ optional($appointment->user)->profile_image ?? default_user_avatar() }}"
                                                        alt="avatar" class="avatar avatar-50 rounded-pill">
                                                    <div class="text-start">
                                                        <h6 class="m-0">
                                                            {{ optional($appointment->user)->first_name . ' ' . optional($appointment->user)->last_name ?? '-' }}
                                                        </h6>
                                                        @php
                                                            $userEmail = optional($appointment->user)->email;
                                                        @endphp
                                                        @if ($userEmail)
                                                            <a href="mailto:{{ $userEmail }}">{{ $userEmail }}</a>
                                                        @else
                                                            <span>-</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        @php
                                            $encounterClosed = false;
                                            if ($appointment->patientEncounter) {
                                                $encounterClosed = ($appointment->patientEncounter->status == 0);
                                            }
                                        @endphp
                                        @if ($encounterClosed)
                                        <div class="col-md-6">
                                            <span class="font-size-14">{{ __('frontend.payment_method') }}</span>
                                            <h6 class="mb-0">
                                                @php
                                                    $paymentMethod = null;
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
                                                        'cash' => 'Cash',
                                                        'wallet' => 'Wallet',
                                                    ];
                                                    
                                                    if ($appointment->appointmenttransaction && $appointment->appointmenttransaction->transaction_type) {
                                                        $methodKey = $appointment->appointmenttransaction->transaction_type;
                                                        $paymentMethod = $paymentMethods[$methodKey] ?? ucwords(str_replace('_', ' ', $methodKey));
                                                    }
                                                    if (!$paymentMethod && $appointment->appointmenttransaction && $appointment->appointmenttransaction->payment_method) {
                                                        $methodKey = $appointment->appointmenttransaction->payment_method;
                                                        $paymentMethod = $paymentMethods[$methodKey] ?? ucwords(str_replace('_', ' ', $methodKey));
                                                    }
                                                    if (!$paymentMethod && $appointment->patientEncounter && $appointment->patientEncounter->billingrecord && $appointment->patientEncounter->billingrecord->payment_method) {
                                                        $methodKey = $appointment->patientEncounter->billingrecord->payment_method;
                                                        $paymentMethod = $paymentMethods[$methodKey] ?? ucwords(str_replace('_', ' ', $methodKey));
                                                    }
                                                    $paymentMethod = $paymentMethod ?: 'Cash';
                                                @endphp
                                                <span class="text-primary">{{ $paymentMethod }}</span>
                                            </h6>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
 

                           
                        </div>

                        <div class="col-lg-4 mt-lg-0 mt-5">
                            <h6 class="pb-1">{{ __('frontend.payment_details') }}</h6>
                            @if (
                                $appointment->status == 'cancelled' &&
                                    optional($appointment->appointmenttransaction)->payment_status != 0 &&
                                    optional($appointment->appointmenttransaction)->transaction_type != 'cash')
                                @php
                                    $refundAmount = $appointment->getRefundAmount(); // Assumes this returns positive or negative amount

                                @endphp
                                <div class="payment-box section-bg rounded">
                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="text-muted small">{{ convertDate($appointment->updated_at) }}</div>
                                            <span
                                                class="badge {{ $refundAmount >= 0 ? 'bg-success' : 'bg-danger' }} rounded-pill px-3 py-2">
                                                {{ $refundAmount >= 0 ? __('frontend.refund_completed') : __('frontend.wallet_deducted') }}
                                            </span>
                                        </div>

                                        <h6 class="fw-bold mb-4">
                                            {{ $refundAmount >= 0 ? __('messages.refund_of') . ' ' . \Currency::format($refundAmount) : __('messages.wallet_deduction') . ' ' . \Currency::format(abs($refundAmount)) }}
                                        </h6>

                                        <div class="row mb-2">
                                            <div class="col-6 text-muted">{{ __('earning.lbl_payment_method') }}</div>
                                            <div class="col-6 text-end text-primary">{{ __('messages.wallet') }}</div>
                                        </div>

                                        <div class="row mb-2">
                                            <div class="col-6 text-muted">{{ __('clinic.price') }}</div>
                                            <div class="col-6 text-end">{{ \Currency::format($appointment->total_amount) }}
                                            </div>
                                        </div>
                                        @if ($appointment->advance_paid_amount != 0)
                                            <div class="row mb-2">
                                                <div class="col-6 text-muted">{{ __('messages.advanced_payment') }} </div>
                                                <div class="col-6 text-end">
                                                    {{ \Currency::format($appointment->advance_paid_amount) }}</div>
                                            </div>
                                        @endif

                                        @if ($appointment->cancellation_charge_amount != 0)
                                            <div class="row mb-2">
                                                <div class="col-6 text-muted">
                                                    {{ __('messages.cancellation_fee') }}
                                                    @if ($appointment->cancellation_type === 'percentage')
                                                        ({{ $appointment->cancellation_charge }}%)
                                                    @else
                                                        ({{ Currency::format($appointment->cancellation_charge) }})
                                                    @endif
                                                </div>
                                        @endif
                                        <hr class="my-3">

                                        <div class="row">
                                            <div class="d-flex justify-content-between align-items-center px-4 py-2 rounded"
                                                style="background-color: {{ $refundAmount >= 0 ? '#e6f4ea' : '#fdecea' }};">

                                                <span
                                                    class="fw-semibold {{ $refundAmount >= 0 ? 'text-success' : 'text-danger' }}">
                                                    {{ $refundAmount >= 0 ? __('messages.refund_amount') : __('frontend.wallet_deducted') }}
                                                </span>

                                                <span class="fw-semibold heading-color">
                                                    {{ \Currency::format(abs($refundAmount)) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @php
                                $transaction = $appointment->patientEncounter !== null && 
                                    optional($appointment->patientEncounter)->billingrecord
                                    ? optional($appointment->patientEncounter)->billingrecord
                                    : $appointment->appointmenttransaction;

                                $totalServiceAmount = 0;
                                $totalServiceDiscount = 0;

                                $hasBillingItems = $appointment->patientEncounter !== null &&
                                    $appointment->patientEncounter->billingrecord !== null &&
                                    optional($appointment->patientEncounter->billingrecord)->billingItem;

                                if ($hasBillingItems) {
                                    foreach ($appointment->patientEncounter->billingrecord->billingItem as $item) {
                                        $itemCalc = \Modules\Appointment\Services\BillingCalculationService::calculateItemAmounts($item);
                                        $totalServiceAmount += $itemCalc['amount_with_inclusive_tax'];
                                        $totalServiceDiscount += $itemCalc['discount_amount'];
                                    }
                                } else {
                                    $totalServiceAmount = ($appointment->service_price ?? 0) + 
                                        (optional($appointment->appointmenttransaction)->inclusive_tax_price ?? 0);
                                }

                                $serviceAmountAfterItemDiscount = $totalServiceAmount - $totalServiceDiscount;
                                $overallDiscountAmount = 0;
                                
                                $hasEncounterDiscount = $appointment->patientEncounter !== null &&
                                    $transaction &&
                                    (optional($transaction)->final_discount ?? null) == 1;

                                if ($hasEncounterDiscount) {
                                    $discountType = optional($transaction)->final_discount_type ?? 'percentage';
                                    $discountValue = optional($transaction)->final_discount_value ?? 0;
                                    $overallDiscountAmount = $discountType === 'percentage'
                                        ? ($serviceAmountAfterItemDiscount * $discountValue) / 100
                                        : $discountValue;
                                    $totalServiceAmount = $serviceAmountAfterItemDiscount;
                                } elseif (optional($appointment->appointmenttransaction)->discount_value > 0) {
                                    $discountType = optional($appointment->appointmenttransaction)->discount_type ?? 'percentage';
                                    $discountValue = optional($appointment->appointmenttransaction)->discount_value;
                                    $overallDiscountAmount = $discountType === 'percentage'
                                        ? ($serviceAmountAfterItemDiscount * $discountValue) / 100
                                        : $discountValue;
                                    
                                    if ($hasBillingItems) {
                                        $totalServiceAmount = $serviceAmountAfterItemDiscount;
                                    }
                                } elseif ($hasBillingItems) {
                                    $totalServiceAmount = $serviceAmountAfterItemDiscount;
                                }

                                $taxData = $appointment->patientEncounter && 
                                    $appointment->patientEncounter->billingrecord
                                    ? optional($appointment->patientEncounter->billingrecord)->tax_data
                                    : optional($appointment->appointmenttransaction)->tax_percentage;
                                
                                $taxBase = $serviceAmountAfterItemDiscount;
                                if ($hasEncounterDiscount) {
                                    $taxBase = $serviceAmountAfterItemDiscount - $overallDiscountAmount;
                                } elseif (!$hasBillingItems && $overallDiscountAmount > 0) {
                                    $taxBase = $serviceAmountAfterItemDiscount - $overallDiscountAmount;
                                }
                                
                                $taxDetails = getBookingTaxamount($taxBase, $taxData);
                                $taxAmount = $taxDetails['total_tax_amount'] ?? 0;
                                $taxBreakdown = $taxDetails['tax_details'] ?? [];
                                $totalPayableAmount = $taxBase + $taxAmount;

                                $bedCharges = 0;
                                $hasBedAllocations = false;
                                
                                if ($appointment->patientEncounter !== null) {
                                    $allBedAllocations = collect();
                                    
                                    if ($appointment->patientEncounter->id) {
                                        $allBedAllocations = \Modules\Bed\Models\BedAllocation::where('encounter_id', $appointment->patientEncounter->id)
                                            ->whereNotNull('encounter_id')
                                            ->whereNull('deleted_at')
                                            ->get();
                                        
                                        if ($allBedAllocations->isNotEmpty()) {
                                            $hasBedAllocations = true;
                                        }
                                    }
                                    
                                    if (!$hasBedAllocations && isset($bedAllocations) && $bedAllocations->isNotEmpty()) {
                                        $hasBedAllocations = true;
                                        $allBedAllocations = $bedAllocations;
                                    }
                                    
                                    if ($hasBedAllocations) {
                                        if ($allBedAllocations->isNotEmpty()) {
                                            $bedCharges = $allBedAllocations->sum('charge') ?? 0;
                                        }
                                        
                                        if ($bedCharges == 0 && $transaction && isset($transaction->bed_charges)) {
                                            $bedCharges = $transaction->bed_charges ?? 0;
                                        }
                                    } else {
                                        $bedCharges = 0;
                                    }
                                }
                                
                                $finalAmount = $totalPayableAmount;
                                if ($hasBedAllocations && $bedCharges > 0) {
                                    $finalAmount = $totalPayableAmount + $bedCharges;
                                }
                                @endphp
                            <div class="payment-box section-bg rounded">
                                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                    <span>{{ __('appointment.service_amount') }}</span>
                                    <span class="text-primary fw-bold">{{ Currency::format($totalServiceAmount) }}</span>
                                </div>

                                @php
                                    $discountToShow = 0;
                                    $discountLabel = '';
                                    $discountTypeToShow = 'percentage';
                                    
                                    if ($hasBillingItems) {
                                        if ($hasEncounterDiscount && $overallDiscountAmount > 0) {
                                            $discountToShow = $overallDiscountAmount;
                                            $discountTypeToShow = optional($transaction)->final_discount_type ?? 'percentage';
                                            $discountValueToShow = optional($transaction)->final_discount_value ?? 0;
                                            $discountLabel = $discountTypeToShow === 'percentage' 
                                                ? $discountValueToShow . '%' 
                                                : Currency::format($discountValueToShow);
                                        }
                                    } else {
                                        if ($overallDiscountAmount > 0) {
                                            $discountToShow = $overallDiscountAmount;
                                            $discountTypeToShow = optional($appointment->appointmenttransaction)->discount_type ?? 'percentage';
                                            $discountValueToShow = optional($appointment->appointmenttransaction)->discount_value ?? 0;
                                            $discountLabel = $discountTypeToShow === 'percentage' 
                                                ? $discountValueToShow . '%' 
                                                : Currency::format($discountValueToShow);
                                        } elseif ($totalServiceDiscount > 0) {
                                            $discountToShow = $totalServiceDiscount;
                                            $discountLabel = __('messages.service_discount');
                                        }
                                    }
                                @endphp
                                
                                @if ($discountToShow > 0)
                                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                        <span>{{ __('messages.discount') }}@if ($overallDiscountAmount > 0 && $discountTypeToShow === 'percentage')({{ $discountLabel }})@elseif ($overallDiscountAmount > 0)({{ $discountLabel }})@endif</span>
                                        <span class="text-success fw-bold">- {{ Currency::format($discountToShow) }}</span>
                                    </div>
                                @endif

                                @if ($taxAmount > 0)
                                    <div class="mb-3">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between tax-total-line"
                                            style="cursor: pointer;" onclick="toggleTaxBreakdown()">
                                            <span>{{ __('frontend.total_tax') }}</span>
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="ph ph-caret-up text-danger" id="taxArrow"
                                                    style="transition: transform 0.3s ease;"></i>
                                                <span class="text-danger fw-bold"
                                                    id="totalTaxDisplay">{{ Currency::format($taxAmount) }}</span>
                                            </div>
                                        </div>

                                        <div id="taxBreakdown" class="tax-breakdown-container"
                                            style="display: none; margin-top: 10px;">
                                            <div class="rounded p-3">
                                                @foreach ($taxBreakdown as $taxItem)
                                                    @php
                                                        $taxName = $taxItem['tax_name'] ?? ($taxItem['title'] ?? ($taxItem['name'] ?? 'Tax'));
                                                        $taxValue = $taxItem['tax_value'] ?? ($taxItem['value'] ?? 0);
                                                        $taxType = $taxItem['tax_type'] ?? ($taxItem['type'] ?? 'percent');
                                                        $taxAmt = $taxItem['tax_amount'] ?? 0;
                                                    @endphp
                                                    <div class="d-flex justify-content-between align-items-center mb-2 text-muted">
                                                        <span>
                                                            @if ($taxType == 'fixed')
                                                                {{ $taxName }}
                                                            @else
                                                                {{ $taxName }} ({{ $taxValue }}%)
                                                            @endif
                                                        </span>
                                                        <span>{{ Currency::format($taxAmt) }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                    <span class="heading-color">{{ __('appointment.total_payable_amount') }}</span>
                                    <span class="fw-bold">{{ Currency::format($totalPayableAmount) }}</span>
                                </div>
                                
                                <hr class="border-top border-gray">

                                @if($hasBedAllocations && $bedCharges > 0)
                                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                    <span>{{ __('messages.bed_price') }}</span>
                                    <span class="heading-color">{{ Currency::format($bedCharges) }}</span>
                                </div>
                                @endif

                                <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                    <span class="fw-bold">{{ __('messages.grand_total') }}</span>
                                    <span class="text-success fw-bold">{{ Currency::format($finalAmount) }}</span>
                                </div>
                                @if (optional($appointment->appointmenttransaction)->advance_payment_status == 1)
                                    <div class="d-flex flex-wrap align-items-center justify-content-between">
                                        <span>{{ __('service.advance_payment_amount') }}({{ $appointment->advance_payment_amount }}%)</span>
                                        <span>{{ Currency::format($appointment->advance_paid_amount) ?? '--' }}</span>
                                    </div>
                                @endif

                                @if (optional($appointment->appointmenttransaction)->advance_payment_status == 1 && $appointment->status == 'checkout')
                                    <div class="d-flex flex-wrap align-items-center justify-content-between pt-2 pb-2 mb-2">
                                        <span>{{ __('service.remaining_amount') }}<span
                                                class="text-capitalize badge bg-success p-2 ms-2">{{ __('appointment.paid') }}</span></span>
                                        <span
                                            class="heading-color">{{ Currency::format($finalAmount - $appointment->advance_paid_amount) }}</span>
                                    </div>
                                @elseif (optional($appointment->appointmenttransaction)->advance_payment_status == 1 &&
                                        optional($appointment->appointmenttransaction)->payment_status != 1 &&
                                        $appointment->status != 'cancelled')
                                    <div class="d-flex flex-wrap align-items-center justify-content-between pt-2 pb-2 mb-2">
                                        <span>{{ __('service.remaining_amount') }}<span
                                                class="text-capitalize badge bg-warning p-2 ms-2">{{ __('appointment.pending') }}</span></span>
                                        <span
                                            class="heading-color">{{ Currency::format($finalAmount - $appointment->advance_paid_amount) }}</span>
                                    </div>
                                @endif

                                @php
                                    $encounterClosed = false;
                                    if ($appointment->patientEncounter) {
                                        $encounterClosed = ($appointment->patientEncounter->status == 0);
                                    }
                                @endphp
                                @if ($encounterClosed)
                                    @php
                                        $displayPaymentMethod = null;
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
                                            'cash' => 'Cash',
                                            'wallet' => 'Wallet',
                                        ];
                                        
                                        if (optional($appointment->appointmenttransaction)->transaction_type) {
                                            $methodKey = optional($appointment->appointmenttransaction)->transaction_type;
                                            $displayPaymentMethod = $paymentMethods[$methodKey] ?? ucwords(str_replace('_', ' ', $methodKey));
                                        }
                                        if (!$displayPaymentMethod && optional($appointment->appointmenttransaction)->payment_method) {
                                            $methodKey = optional($appointment->appointmenttransaction)->payment_method;
                                            $displayPaymentMethod = $paymentMethods[$methodKey] ?? ucwords(str_replace('_', ' ', $methodKey));
                                        }
                                        if (!$displayPaymentMethod && $appointment->patientEncounter && optional($appointment->patientEncounter->billingrecord)->payment_method) {
                                            $methodKey = optional($appointment->patientEncounter->billingrecord)->payment_method;
                                            $displayPaymentMethod = $paymentMethods[$methodKey] ?? ucwords(str_replace('_', ' ', $methodKey));
                                        }
                                        $displayPaymentMethod = $displayPaymentMethod ?: 'Cash';
                                    @endphp
                                    <div class="d-flex flex-wrap align-items-center justify-content-between pt-2 pb-2 mb-2">
                                        <span class="fw-semibold">{{ __('appointment.lbl_payment_method') }}</span>
                                        <span class="text-primary fw-bold">
                                            {{ $displayPaymentMethod }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <div class="d-flex justify-content-end mt-4">
                                @if (
                                    $advancePaid &&
                                        $appointment->status == 'check_in' &&
                                        optional($appointment->appointmenttransaction)->payment_status == 0 &&
                                        optional($appointment->patientEncounter)->status == 1)
                                    <a href="#" class="btn btn-secondary" data-bs-toggle="modal"
                                        data-bs-target="#paymentModal">{{ __('frontend.pay_now') }}
                                        {{ Currency::format($finalAmount - $appointment->advance_paid_amount) }}</a>
                                @elseif(
                                    $appointment->status == 'check_in' &&
                                        optional($appointment->appointmenttransaction)->payment_status == 0 &&
                                        optional($appointment->patientEncounter)->status == 1)
                                    <a href="#" class="btn btn-secondary" data-bs-toggle="modal"
                                        data-bs-target="#paymentModal">{{ __('frontend.pay_now') }}
                                        {{ Currency::format($finalAmount) }}</a>
                                @endif
                            </div>
                        </div>


                        

                        <div class="mt-5 pt-3">
                            <h6 class="font-size-18">{{ __('frontend.service_detail') }}
                            </h6>
                            <div class="section-bg payment-box rounded">

                                @php
                                    $isEncounter = $appointment->patientEncounter !== null;
                                @endphp

                                @if (! $isEncounter)
                                    <div
                                        class="d-flex align-items-md-center bg-body p-4 rounded flex-md-row flex-column gap-3 payment-box-info">
                                        <div class="detail-box">
                                            <img src="{{ optional($appointment->clinicservice)->file_url ?? default_file_url() }}"
                                                alt="service" class="avatar avatar-80 rounded-pill">
                                        </div>

                                        <div class="row">
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <a
                                                        href="{{ route('service-details', ['id' => optional($appointment->clinicservice)->id]) }}">
                                                        <b>{{ optional($appointment->clinicservice)->name ?? '-' }}</b>
                                                    </a>
                                                    <div class="mt-2">
                                                        {{ optional($appointment->clinicservice)->description ?? ' ' }}
                                                    </div>
                                                </div>
                                            </div>
                                            @php
                                                $payableAmount = $appointment->service_price ?? 0;
                                                $inclusiveTaxPrice =
                                                    optional($appointment->appointmenttransaction)
                                                        ->inclusive_tax_price ?? 0;
                                                $originalPrice = $payableAmount + $inclusiveTaxPrice;

                                                $finalPrice = $originalPrice;
                                                if (optional($appointment->appointmenttransaction)->discount_value > 0) {
                                                    if (
                                                        optional($appointment->appointmenttransaction)->discount_type ===
                                                        'percentage'
                                                    ) {
                                                        $discountAmount =
                                                            $originalPrice *
                                                            (optional($appointment->appointmenttransaction)
                                                                ->discount_value /
                                                                100);
                                                    } else {
                                                        $discountAmount = optional(
                                                            $appointment->appointmenttransaction,
                                                        )->discount_value;
                                                    }
                                                    $finalPrice = max(0, $originalPrice - $discountAmount);
                                                }
                                            @endphp
                                            @if (optional($appointment->appointmenttransaction)->discount_value > 0)
                                                <div class="d-flex align-items-center gap-2">
                                                    <h6 class="mb-0">
                                                        {{ Currency::format($finalPrice) }}
                                                        <span class="text-success ms-2">
                                                            ({{ optional($appointment->appointmenttransaction)->discount_value }}{{ optional($appointment->appointmenttransaction)->discount_type === 'percentage' ? '%' : '' }}
                                                            {{ __('frontend.off') }})
                                                        </span>
                                                    </h6>
                                                    <del class="text-muted">{{ Currency::format($originalPrice) }}</del>
                                                </div>
                                            @else
                                                <h6 class="mb-0">
                                                    {{ Currency::format($finalPrice) }}
                                                </h6>
                                            @endif
                                            @if ($inclusiveTaxPrice > 0)
                                                <small class="text-secondary"><i>{{ __('messages.lbl_with_inclusive_tax') }}</i></small>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    @php
                                        $billingRecord = optional(optional($appointment->patientEncounter)->billingrecord);
                                        $billingItems = collect(optional($billingRecord)->billingItem ?? []);
                                    @endphp

                                    @forelse ($billingItems as $item)
                                        @php
                                            $service = $item->clinicservice ?? null;
                                            $serviceImage = optional($service)->file_url ?? default_file_url();
                                            $serviceName = optional($service)->name ?? ($item->item_name ?? '-');
                                            $serviceDescription = optional($service)->description ?? '';
                                            $quantity = $item->quantity ?? 1;
                        
                        $baseAmount = $item->service_amount ?? 0;
                        $serviceModel = null;
                        if (!empty($item->item_id)) {
                            $serviceModel = \Modules\Clinic\Models\ClinicsService::where('id', $item->item_id)->first();
                        }
                        
                        $discountValue = $item->discount_value ?? 0;
                        $discountType = $item->discount_type ?? 'percentage';
                        $discountStatus = $item->discount_status ?? null;
                        
                        if (empty($discountValue) || $discountValue == 0) {
                            if ($serviceModel && !empty($serviceModel->discount_value) && $serviceModel->discount_value > 0) {
                                $discountValue = $serviceModel->discount_value;
                                $discountType = $serviceModel->discount_type ?? 'percentage';
                                $discountStatus = 1;
                            }
                        }
                        
                        $hasDiscount = $discountValue > 0 && ($discountStatus === null || $discountStatus == 1);
                        $discountAmount = 0;
                        $discountLabel = '';
                        
                        if ($hasDiscount) {
                            if ($discountType === 'percentage') {
                                $discountAmount = ($baseAmount * $discountValue) / 100;
                                $discountLabel = $discountValue . '%';
                            } else {
                                $discountAmount = $discountValue;
                                $discountLabel = Currency::format($discountValue);
                            }
                        }
                        
                        $discountedAmount = $baseAmount - $discountAmount;
                        
                        $inclusiveTax = 0;
                        if ($serviceModel && $serviceModel->is_inclusive_tax == 1 && !empty($serviceModel->inclusive_tax)) {
                            $inclusiveTaxJson = json_decode($serviceModel->inclusive_tax, true);
                            if (is_array($inclusiveTaxJson)) {
                                foreach ($inclusiveTaxJson as $tax) {
                                    if (isset($tax['status']) && $tax['status'] == 1) {
                                        if ($tax['type'] == 'percent') {
                                            $inclusiveTax += ($discountedAmount * $tax['value']) / 100;
                                        } elseif ($tax['type'] == 'fixed') {
                                            $inclusiveTax += $tax['value'];
                                        }
                                    }
                                }
                            }
                        }
                        
                        if ($inclusiveTax == 0 && (empty($item->item_id) || !isset($serviceModel) || ($serviceModel && $serviceModel->is_inclusive_tax != 1))) {
                            $inclusiveTax = $item->inclusive_tax_amount ?? 0;
                        }
                        
                        $originalInclusiveTax = 0;
                        if ($serviceModel && $serviceModel->is_inclusive_tax == 1 && !empty($serviceModel->inclusive_tax)) {
                            $inclusiveTaxJson = json_decode($serviceModel->inclusive_tax, true);
                            if (is_array($inclusiveTaxJson)) {
                                foreach ($inclusiveTaxJson as $tax) {
                                    if (isset($tax['status']) && $tax['status'] == 1) {
                                        if ($tax['type'] == 'percent') {
                                            $originalInclusiveTax += ($baseAmount * $tax['value']) / 100;
                                        } elseif ($tax['type'] == 'fixed') {
                                            $originalInclusiveTax += $tax['value'];
                                        }
                                    }
                                }
                            }
                        } else {
                            $originalInclusiveTax = $item->inclusive_tax_amount ?? 0;
                        }
                        
                        $originalPrice = $baseAmount + $originalInclusiveTax;
                        $finalPrice = $discountedAmount + $inclusiveTax;
                                        @endphp

                                        <div
                                            class="d-flex align-items-md-center bg-body p-4 rounded flex-md-row flex-column gap-3 payment-box-info mb-3">
                                            <div class="detail-box">
                                                <img src="{{ $serviceImage }}" alt="service"
                                                    class="avatar avatar-80 rounded-pill">
                                            </div>

                                            <div class="row flex-grow-1">
                                                <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                                                    <div>
                                                        @if ($service->id ?? false)
                                                            <a href="{{ route('service-details', ['id' => $service->id]) }}">
                                                                <b>{{ $serviceName }}</b>
                                                            </a>
                                                        @else
                                                            <b>{{ $serviceName }}</b>
                                                        @endif
                                                        @if ($serviceDescription)
                                                            <div class="mt-2">
                                                                {{ $serviceDescription }}
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <div class="text-md-end">
                                                        <span class="badge bg-light text-dark">{{ __('product.quantity') }}:
                                                            {{ $quantity }}</span>
                                                    </div>
                                                </div>

                                                <div class="mt-3">
                                                    @if ($hasDiscount)
                                                        <div class="d-flex align-items-center gap-2">
                                                            <h6 class="mb-0">
                                                                {{ Currency::format($finalPrice) }}
                                                                <span class="text-success ms-2">
                                                                    ({{ $discountLabel }}
                                                                    {{ __('frontend.off') }})
                                                                </span>
                                                            </h6>
                                                            @if ($originalPrice > 0)
                                                                <del class="text-muted">{{ Currency::format($originalPrice) }}</del>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <h6 class="mb-0">
                                                            {{ Currency::format($finalPrice) }}
                                                        </h6>
                                                    @endif

                                                    @if ($inclusiveTax > 0)
                                                        <small class="text-secondary d-block"><i>{{ __('messages.lbl_with_inclusive_tax') }}</i></small>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-4 text-danger">
                                            {{ __('appointment.no_service_found') }}
                                        </div>
                                    @endforelse
                                @endif
                            </div>
                        </div>
                        
                        
                    </div>
                    {{-- Review Section (After Rating) --}}
                    @if (!empty($userReview))
                        <div class="col-lg-8">
                            <div class="mt-5 pt-3">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="font-size-18 mb-0">{{ __('frontend.your_review') }}</h6>
                                    <div class="d-flex align-items-center gap-2">
                                        <button class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center edit-review-btn" 
                                            data-bs-toggle="modal"
                                            data-bs-target="#review-service"
                                            data-service-id="{{ optional($appointment->clinicservice)->id }}"
                                            data-doctor-id="{{ optional($appointment->doctor)->id }}"
                                            data-review-id="{{ $userReview->id }}"
                                            data-rating="{{ $userReview->rating }}"
                                            data-review-msg="{{ $userReview->review_msg }}"
                                            title="{{ __('frontend.edit') }}"
                                            style="width: 32px; height: 32px; padding: 0;">
                                            <i class="ph ph-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger d-flex align-items-center justify-content-center delete-rating-btn" 
                                            data-review-id="{{ $userReview->id }}"
                                            title="{{ __('frontend.delete') }}"
                                            style="width: 32px; height: 32px; padding: 0;">
                                            <i class="ph ph-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="section-bg payment-box rounded p-4">
                                    <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
                                        <div class="d-flex align-items-center gap-2 rounded-pill bg-primary-subtle badge px-3 py-2">
                                            <i class="ph-fill ph-star text-warning"></i>
                                            <span class="font-size-14 fw-bold">{{ $userReview->rating ?? 0 }}</span>
                                        </div>
                                        <h6 class="mb-0">{{ $userReview->title ?? __('frontend.review') }}</h6>
                                        <span class="text-muted font-size-12">
                                            {{ convertDate($userReview->created_at, 'date') }}
                                        </span>
                                    </div>
                                    @if (!empty($userReview->review_msg))
                                        <div class="mt-3 pt-3 border-top">
                                            <p class="mb-0 text-muted" style="word-wrap: break-word; white-space: pre-wrap; line-height: 1.6;">{{ $userReview->review_msg }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                    {{-- Bed Allocation Details --}}
                        @php
                            if (!isset($bedAllocations) || $bedAllocations === null) {
                                $bedAllocations = collect();
                                
                                if ($appointment->patientEncounter) {
                                    if ($appointment->patientEncounter->id) {
                                        $bedAllocations = \Modules\Bed\Models\BedAllocation::where('encounter_id', $appointment->patientEncounter->id)
                                            ->whereNotNull('encounter_id')
                                            ->whereNull('deleted_at')
                                            ->with(['patient', 'bedMaster.bedType', 'bedType', 'patientEncounter'])
                                            ->orderBy('assign_date', 'desc')
                                            ->get();
                                    }
                                    
                                    if ($bedAllocations->isEmpty()) {
                                        $encounterBedAllocations = $appointment->patientEncounter->bedAllocations;
                                        if ($encounterBedAllocations) {
                                            if ($encounterBedAllocations instanceof \Illuminate\Database\Eloquent\Collection) {
                                                $bedAllocations = $encounterBedAllocations;
                                            } else {
                                                $bedAllocations = collect([$encounterBedAllocations]);
                                            }
                                        }
                                    }
                                }
                            }
                            
                            if (!($bedAllocations instanceof \Illuminate\Support\Collection)) {
                                $bedAllocations = collect($bedAllocations);
                            }
                        @endphp
                        @if ($bedAllocations->isNotEmpty())
                            <div class="mt-5 pt-3">
                                <h6 class="font-size-18">Bed Allocation Details</h6>
                                <div class="section-bg payment-box rounded">
                                    @include(
                                        'appointment::backend.patient_encounter.component.bed_allocation_table',
                                        [
                                            'data' => $appointment,
                                            'bedAllocations' => $bedAllocations,
                                            'hideActions' => true,
                                        ]
                                    )
                                </div>
                            </div>
                        @endif

                    

                        </div>
                </div>
            </div>
        </div>
     

        {{-- Encounter modal --}}
        <div class="modal modal-xl fade" id="encounter-details-view">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content section-bg position-relative rounded">
                    <div class="modal-body modal-body-inner modal-enocunter-detail">
                        <div class="close-modal-btn" data-bs-dismiss="modal">
                            <i class="ph ph-x align-middle"></i>
                        </div>

                        @php
                            $problems = $medical_history->get('encounter_problem', collect());
                            $observations = $medical_history->get('encounter_observations', collect());
                            $notes = $medical_history->get('encounter_notes', collect());
                        @endphp

                        <div class="encounter-box mt-5">
                            <a class="d-flex justify-content-between gap-3 mb-2 encounter-list" href="#problem"
                                data-bs-toggle="collapse">
                                <p class="mb-0 h6">{{ __('frontend.problem') }}
                                </p>
                                <i class="ph ph-caret-down"></i>
                            </a>
                            <div id="problem" class="collapse rounded encounter-inner-box">
                                @if ($problems->isNotEmpty())
                                    @foreach ($problems as $problem)
                                        <p class="font-size-14">{{ $loop->iteration }}. {{ $problem->title }}</p>
                                    @endforeach
                                @else
                                    <p class="font-size-12 mb-0 text-danger text-center">
                                        {{ __('frontend.no_problems_found') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                        <div class="encounter-box mt-5">
                            <a class="d-flex justify-content-between gap-3 mb-2 encounter-list" href="#observation"
                                data-bs-toggle="collapse">
                                <p class="mb-0 h6">{{ __('frontend.observation') }}
                                </p>
                                <i class="ph ph-caret-down"></i>
                            </a>
                            <div id="observation" class="collapse  encounter-inner-box rounded">
                                @if ($observations->isNotEmpty())
                                    @foreach ($observations as $observation)
                                        <p class="font-size-14">{{ $loop->iteration }}. {{ $observation->title }}</p>
                                    @endforeach
                                @else
                                    <p class="font-size-12 mb-0 text-danger text-center">
                                        {{ __('frontend.no_observation_found') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                        <div class="encounter-box mt-5">
                            <a class="d-flex justify-content-between gap-3 mb-2 encounter-list" href="#notes"
                                data-bs-toggle="collapse">
                                <p class="mb-0 h6">{{ __('frontend.notes') }}
                                </p>
                                <i class="ph ph-caret-down"></i>
                            </a>
                            <div id="notes" class="collapse  encounter-inner-box rounded">
                                @if ($observations->isNotEmpty())
                                    @foreach ($notes as $note)
                                        <p class="font-size-14 mb-0">{{ $loop->iteration }}. {{ $note->title }}</p>
                                    @endforeach
                                @else
                                    <p class="font-size-12 mb-0 text-danger text-center">{{ __('frontend.no_note_found') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                        <div class="encounter-box mt-5">
                            <a class="d-flex justify-content-between gap-3 mb-2 encounter-list"
                                href="#medical-report-{{ $appointment->id }}" data-bs-toggle="collapse">
                                <p class="mb-0 h6">Medical Report</p>
                                <i class="ph ph-caret-down"></i>
                            </a>
                            <div id="medical-report-{{ $appointment->id }}" class="collapse encounter-inner-box rounded">
                                @if ($medical_report && $medical_report->file_url)
                                    <a href="{{ asset($medical_report->file_url) }}" download class="btn btn-primary">
                                        Download Report
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="encounter-box mt-5">
                            <a class="d-flex justify-content-between gap-3 mb-2 encounter-list"
                                href="#body_chart-{{ $appointment->id }}" data-bs-toggle="collapse">
                                <p class="mb-0 h6">Body chart</p>
                                <i class="ph ph-caret-down"></i>
                            </a>
                            <div id="body_chart-{{ $appointment->id }}" class="collapse  encounter-inner-box rounded">
                                @if ($bodychart->isNotEmpty())
                                    <div class="d-flex  flex-wrap gap-3">
                                        @foreach ($bodychart as $chart)
                                            @foreach ($chart->media as $media)
                                                <!-- Iterate through the media collection -->
                                                <div class="body-chart-content text-center">
                                                    <div class="image mb-2">
                                                        <img src="{{ asset($media->getUrl()) }}" alt="{{ $media->name }}"
                                                            class="img-fluid" width="100" height="100">
                                                    </div>
                                                    <a href="{{ asset($media->getUrl()) }}" download>
                                                        Download
                                                    </a>
                                                </div>
                                            @endforeach
                                        @endforeach
                                    </div>
                                @else
                                    <p class="font-size-12 mb-0 text-danger text-center">No report found</p>
                                @endif
                            </div>
                        </div>
                        @if (checkPlugin('pharma') == 'active')
                            @php
                                $totalPrescriptions = $prescriptions->count();
                                $showViewMore = $totalPrescriptions > 2;
                            @endphp
                            <div class="encounter-box mt-5">
                                <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                                    <a class="encounter-list d-flex align-items-center" href="#medicine-{{ $appointment->id }}" data-bs-toggle="collapse" style="text-decoration: none;">
                                        <p class="mb-0 h6">Medicine</p>
                                    </a>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($showViewMore)
                                            <a href="{{ route('medicineList', ['encounter_id' => $appointment->patientEncounter->id]) }}" class="text-primary fw-semibold" style="cursor: pointer; text-decoration: none; font-size: 0.875rem;">
                                                <span id="view-more-medicine-{{ $appointment->id }}">View All</span>
                                            </a>
                                        @endif
                                        <a class="encounter-list" href="#medicine-{{ $appointment->id }}" data-bs-toggle="collapse" style="text-decoration: none;">
                                            <i class="ph ph-caret-down"></i>
                                        </a>
                                    </div>
                                </div>
                                <div id="medicine-{{ $appointment->id }}" class="collapse encounter-inner-box rounded">
                                    @if ($prescriptions->isNotEmpty())
                                        @foreach ($prescriptions as $prescription)
                                            <div class="encounter-prescription-box medicine-item" @if($loop->iteration > 2 && $showViewMore) style="display: none;" @endif>
                                                <h6 class="mb-3 fw-semibold text-primary">Medicine {{ $loop->iteration }}</h6>
                                                <div class="mt-3">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <span class="font-size-14 mb-2">name:</span>
                                                            <h6 class="font-size-14 mb-0">{{ $prescription->name }}</h6>
                                                        </div>
                                                        <div class="col-md-6 mt-md-0 mt-4">
                                                            <span class="font-size-14 mb-2">price:</span>
                                                            <h6 class="font-size-14 mb-0">{{ \Currency::format($prescription->total_amount ?? 0) }}
                                                            </h6>
                                                        </div>
                                                       
                                                    </div>
                                                </div>
          
                                                <div class="mt-3">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <span class="font-size-14 mb-2">Frequency:</span>
                                                            <h6 class="font-size-14 mb-0">{{ $prescription->frequency }}</h6>
                                                        </div>
                                                        <div class="col-md-6 mt-md-0 mt-4">
                                                            <span class="font-size-14 mb-2">Days:</span>
                                                            <h6 class="font-size-14 mb-0">{{ $prescription->duration }} Days
                                                            </h6>
                                                        </div>
                                                       
                                                    </div>
                                                </div>
                                                <div class="mt-3">
                                                    <div class="row">
                                                        @if ($prescription->instruction)
                                                            <div class="col-md-6 mt-md-0 mt-4">
                                                                <span class="font-size-14 mb-2">prescription:</span>
                                                                <h6 class="font-size-14 mb-0">{{ $prescription->instruction }}
                                                                </h6>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <p class="font-size-12 mb-0 text-danger text-center">No prescription found</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                        <div class="encounter-box mt-5">
                            <a class="d-flex justify-content-between gap-3 mb-2 encounter-list" href="#prescription"
                                data-bs-toggle="collapse">
                                <p class="mb-0 h6">{{ __('frontend.prescription') }}</p>
                                <i class="ph ph-caret-down"></i>
                            </a>
                            <div id="prescription" class="collapse encounter-inner-box rounded">
                                @if ($prescriptions->isNotEmpty())
                                    @foreach ($prescriptions as $prescription)
                                        @if (checkPlugin('pharma') !== 'active')
                                            <div class="encounter-prescription-box">
                                                <h6>{{ $prescription->name }}</h6>
                                                @if ($prescription->instruction)
                                                    <p class="font-size-14 mb-0">{{ $prescription->instruction }}</p>
                                                @endif

                                                <div class="mt-3 pt-3 border-top mb-3">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <span class="font-size-14 mb-2">{{ __('frontend.frequency') }}
                                                            </span>
                                                            <h6 class="font-size-14">{{ $prescription->frequency }}</h6>
                                                        </div>
                                                        <div class="col-md-6 mt-md-0 mt-4">
                                                            <span class="font-size-14 mb-2">{{ __('frontend.days') }}:
                                                            </span>
                                                            <h6 class="font-size-14">{{ $prescription->duration }}
                                                                {{ __('frontend.days') }}
                                                            </h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                    @if (checkPlugin('pharma') == 'active')
                                        @if ($prescriptionBill != null)
                                            <div class="encounter-prescription-box">
                                                <div class="mt-3">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <span class="font-size-14 mb-2">Exclusive Tax:</span><br>
                                                            <span
                                                                class="text-primary">{{ Currency::format($prescriptionBill->exclusive_tax_amount ?? 0) }}</span>
                                                        </div>
                                                        <div class="col-md-6 mt-md-0 mt-4">
                                                            <span class="font-size-14 mb-2">Total Amount:</span><br>
                                                            <span
                                                                class="text-primary">{{ Currency::format($prescriptionBill->total_amount ?? 0) }}</span>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="encounter-prescription-box">
                                            <div class="mt-3">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <span class="font-size-14 mb-2">Prescription Status:</span><br>
                                                        @if ($prescription->encounter->prescription_status == 1)
                                                            <span class="badge bg-success">Completed</span>
                                                        @else
                                                            <span class="badge bg-warning text-dark">Pending</span>
                                                        @endif
                                                    </div>
                                                    <div class="col-md-6 mt-md-0 mt-4">
                                                        <span class="font-size-14 mb-2">Payment Status:</span><br>
                                                        @if ($prescription->encounter->prescription_payment_status == 1)
                                                            <span class="badge bg-success">Paid</span>
                                                        @else
                                                            <span class="badge bg-warning text-dark">Unpaid</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @else
                                    <p class="font-size-12 mb-0 text-danger text-center">
                                        {{ __('frontend.no_prescription_found') }}
                                    </p>
                                @endif
                            </div>

                            <div class="encounter-box mt-5">
                                <a class="d-flex justify-content-between gap-3 mb-2 encounter-list" href="#soap"
                                    data-bs-toggle="collapse">
                                    <p class="mb-0 h6">{{ __('frontend.soap') }}
                                    </p>
                                    <i class="ph ph-caret-down"></i>
                                </a>
                                <div id="soap" class="collapse encounter-inner-box rounded">
                                    @if ($soap)

                                        <div class="border-top mb-3">
                                            <div class="row">
                                                <div class="col-md-6 ">

                                                    <h6 class="font-size-14">{{ __('frontend.subjective') }}</h6>

                                                    <span class="font-size-14 mb-2">{{ $soap->subjective }}</span>

                                                </div>
                                                <div class="col-md-6 ">
                                                    <h6 class="font-size-14 mb-2">{{ __('frontend.objective') }}
                                                    </h6>
                                                    <span class="font-size-14">{{ $soap->objective }}</span>

                                                </div>

                                                <div class="col-md-6 ">
                                                    <h6 class="font-size-14">{{ __('frontend.assessment') }}
                                                    </h6>
                                                    <span class="font-size-14 mb-2">
                                                        {{ $soap->assessment }}
                                                    </span>

                                                </div>
                                                <div class="col-md-6 ">
                                                    <h6 class="font-size-14">{{ __('frontend.plan') }}
                                                    </h6>
                                                    <span class="font-size-14 mb-2">
                                                        {{ $soap->plan }}
                                                    </span>

                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <p class="font-size-12 mb-0 text-danger text-center">
                                            {{ __('frontend.no_soap_found') }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Modal -->
        <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content section-bg rounded">
                    <div class="close-modal-btn" data-bs-dismiss="modal">
                        <i class="ph ph-x align-middle"></i>
                    </div>
                    <div class="modal-body modal-payemnt-inner">
                        <h6 class="mb-3 font-size-18" id="paymentModalLabel">{{ __('frontend.payment_method') }}</h6>
                        <div class="payment-modal-box rounded">
                            @foreach ($paymentMethods as $method)
                                <div
                                    class="form-check payment-method-items ps-0 d-flex justify-content-between align-items-center gap-3">
                                    <label class="form-check-label d-flex gap-2 align-items-center"
                                        for="method-{{ $method }}">
                                        <img src="{{ asset('dummy-images/payment_icons/' . strtolower($method) . '.svg') }}"
                                            alt="{{ $method }}" style="width: 20px; height: 20px;">
                                        <span class="h6 fw-semibold m-0">{{ $method }}</span>
                                    </label>
                                    <input class="form-check-input" type="radio" name="payment_method"
                                        value="{{ $method }}" id="method-{{ $method }}"
                                        @if ($method === 'cash') checked @endif>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-end mt-5">
                            <button class="btn btn-secondary" id="pay_now"
                                data-bs-dismiss="modal">{{ __('frontend.submit') }}</button>
                    </div>
                </div>
            </div>
        </div>
        </div>

        {{-- Review Service Modal --}}
        @include('frontend::components.section.review')
@endsection

@push('after-scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .tax-total-line {
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
            transition: background-color 0.2s ease;
        }
/* 
        .tax-total-line:hover {
            background-color: #f8f9fa;
            border-radius: 4px;
            padding: 8px 12px;
            margin: 0 -12px;
        } */

        #taxArrow {
            font-size: 14px;
        }

        .tax-breakdown-container {
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .tax-breakdown-container .bg-light {
            background-color: #f8f9fa !important;
            border: 1px solid #dee2e6 !important;
            border-radius: 8px !important;
        }

        .tax-breakdown-container .d-flex {
            font-size: 14px;
        }

        .tax-breakdown-container .d-flex:last-child {
            margin-bottom: 0 !important;
        }
    </style>
    <script>
        $(document).ready(function() {
            const paymentModalElement = document.getElementById('paymentModal');
            if (paymentModalElement && paymentModalElement.parentNode !== document.body) {
                document.body.appendChild(paymentModalElement);
            }
            $('.delete-rating-btn').on('click', function() {
                const reviewId = $(this).data('review-id');

                Swal.fire({
                    title: 'Are you sure you want to remove your review?',
                    text: 'Once deleted, your review cannot be recovered',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: 'var(--bs-secondary)',
                    cancelButtonColor: 'var(--bs-gray-500)',
                    confirmButtonText: 'Delete Review',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ route('delete-rating') }}',
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                id: reviewId
                            },
                            success: function(data) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: data.message
                                });
                                location.reload();
                            },
                            error: function(xhr, status, error) {
                                console.error('Error:', error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: 'There was an error deleting the review. Please try again.'
                                });
                            }
                        });
                    }
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                @if (session('paymentDetails'))
                    const paymentDetails = @json(session('paymentDetails'));
                    Swal.fire({
                        title: 'Payment Success',
                        html: `
                <p>Your appointment with <strong>Dr. ${paymentDetails.doctorName}</strong> at
                <strong>${paymentDetails.clinicName}</strong> has been confirmed on
                <strong>${new Date(paymentDetails.appointmentDate).toLocaleDateString()}</strong> at
                <strong>${new Date('1970-01-01T' + paymentDetails.appointmentTime).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</strong>.</p>
                <div>
                    <p><strong>Booking ID:</strong> #${paymentDetails.bookingId}</p>
                    <p><strong>Payment via:</strong>${paymentDetails.paymentVia}</p>
                    <p><strong>Total Payment:</strong>${paymentDetails.currency} ${paymentDetails.totalAmount}</p>
                </div>
            `,
                        icon: 'success',
                        confirmButtonText: 'Close',
                        confirmButtonColor: '#FF6F61',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('appointment-list') }}";
                        }
                    });
                @endif
            });

            const payNowButton = document.querySelector('#pay_now');

            if (!payNowButton) {
                return;
            }

            payNowButton.addEventListener('click', async function() {
                const appointmentId = "{{ $appointment->id }}";
                const selectedPaymentInput = document.querySelector('input[name="payment_method"]:checked');

                if (!selectedPaymentInput) {
                    console.warn('No payment method selected.');
                    return;
                }

                const selectedPaymentMethod = selectedPaymentInput.value;
                const baseUrl = "{{ url('/') }}";
                const totalAmount = parseFloat("{{ $appointment->total_amount }}");
                const advancePaymentAmount = parseFloat("{{ $appointment->advance_payment_amount }}");
                const advancePaymentStatus = parseInt("{{ $appointment->advance_payment_status }}");

                if (selectedPaymentMethod === 'Wallet') {
                    try {
                        const response = await fetch("{{ route('check.wallet.balance') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                totalAmount: advancePaymentStatus === 1 ?
                                    advancePaymentAmount : totalAmount
                            })
                        });

                        const data = await response.json();

                        if (!data.success || (advancePaymentStatus === 1 ? data.balance <
                                advancePaymentAmount :
                                data.balance < totalAmount)) {
                            successSnackbar('Insufficient balance. Please add funds in wallet')
                            return;
                        }
                    } catch (error) {
                        console.error('Error checking wallet balance:', error);
                        return;
                    }
                }

                fetch(`${baseUrl}/pay-now`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            appointment_id: appointmentId,
                            transaction_type: selectedPaymentMethod,
                            totalAmount: advancePaymentStatus === 1 ? advancePaymentAmount :
                                totalAmount
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        } else if (data.status) {
                            if (selectedPaymentMethod === 'Wallet') {
                                const paymentDetails = {
                                    doctorName: "{{ optional($appointment->doctor)->first_name }} {{ optional($appointment->doctor)->last_name }}",
                                    clinicName: "{{ optional($appointment->cliniccenter)->name }}",
                                    appointmentDate: "{{ $appointment->appointment_date }}",
                                    appointmentTime: "{{ $appointment->appointment_time }}",
                                    bookingId: appointmentId,
                                    paymentVia: selectedPaymentMethod,
                                    currency: "{{ $appointment->currency_symbol }}",
                                    totalAmount: advancePaymentStatus === 1 ?
                                        advancePaymentAmount.toFixed(
                                            2) : totalAmount.toFixed(2)
                                };

                                Swal.fire({
                                    title: 'Payment Success',
                                    html: `
                        <p>Your appointment with <strong>Dr. ${paymentDetails.doctorName}</strong> at
                        <strong>${paymentDetails.clinicName}</strong> has been confirmed on
                        <strong>${new Date(paymentDetails.appointmentDate).toLocaleDateString()}</strong> at
                        <strong>${new Date('1970-01-01T' + paymentDetails.appointmentTime).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</strong>.</p>
                        <div>
                            <p><strong>Booking ID:</strong> #${paymentDetails.bookingId}</p>
                            <p><strong>Payment via:</strong>${paymentDetails.paymentVia}</p>
                            <p><strong>Total Payment:</strong>${paymentDetails.currency} ${paymentDetails.totalAmount}</p>
                        </div>
                    `,
                                    icon: 'success',
                                    confirmButtonText: 'Close',
                                    confirmButtonColor: '#FF6F61',
                                    allowOutsideClick: false
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.href =
                                        `${baseUrl}/appointment-list`;
                                    }
                                });
                            } else {
                                window.location.href = `${baseUrl}/appointment-list`;
                            }
                        } else {
                            alert(data.message || 'Payment failed.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred during payment processing.');
                    });
            });
        });

        // Toggle tax breakdown function
        function toggleTaxBreakdown() {
            const breakdown = document.getElementById('taxBreakdown');
            const arrow = document.getElementById('taxArrow');

            if (breakdown.style.display === 'none' || breakdown.style.display === '') {
                // Show breakdown
                breakdown.style.display = 'block';
                arrow.style.transform = 'rotate(0deg)'; // Keep arrow pointing up when expanded
            } else {
                // Hide breakdown
                breakdown.style.display = 'none';
                arrow.style.transform = 'rotate(180deg)'; // Rotate arrow down when collapsed
            }
        }

        // Toggle medicines function
        function toggleMedicines(appointmentId) {
            const medicineContainer = document.getElementById('medicine-' + appointmentId);
            if (!medicineContainer) return;
            
            const medicineItems = medicineContainer.querySelectorAll('.medicine-item');
            const viewMoreBtn = document.getElementById('view-more-medicine-' + appointmentId);
            
            if (!medicineItems.length || !viewMoreBtn) return;
            
            const totalItems = medicineItems.length;
            if (totalItems <= 2) return;
            
            // Check current state by looking at the 3rd item (index 2)
            const thirdItem = medicineItems[2];
            const computedStyle = window.getComputedStyle(thirdItem);
            const isCurrentlyHidden = thirdItem.style.display === 'none' || computedStyle.display === 'none';
            
            // Toggle all items after the 2nd one
            medicineItems.forEach((item, index) => {
                if (index >= 2) {
                    if (isCurrentlyHidden) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                }
            });
            
            // Update button text
            if (isCurrentlyHidden) {
                viewMoreBtn.textContent = 'View Less';
            } else {
                viewMoreBtn.textContent = 'View More (' + (totalItems - 2) + ' more)';
            }
        }

        // ============================================
        // Modal Utility Functions
        // ============================================

        /**
         * Safely open a Bootstrap modal with fallback support
         * @param {jQuery} $modal - jQuery modal element
         */
        function openModal($modal) {
            if (!$modal || $modal.length === 0) {
                console.error('Modal element not found');
                return false;
            }

            setTimeout(function() {
                try {
                    // Try jQuery modal (Bootstrap 4)
                    if (typeof $.fn.modal !== 'undefined' && $.fn.modal.Constructor) {
                        $modal.modal('show');
                        return true;
                    }
                    // Try Bootstrap 5
                    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        try {
                            const modalElement = $modal[0];
                            if (modalElement) {
                                let modalInstance = bootstrap.Modal.getInstance(modalElement);
                                if (!modalInstance) {
                                    modalInstance = new bootstrap.Modal(modalElement, {
                                        backdrop: true,
                                        keyboard: true,
                                        focus: true
                                    });
                                }
                                modalInstance.show();
                                return true;
                            }
                        } catch (bsError) {
                            console.warn('Bootstrap modal error, using fallback:', bsError);
                        }
                    }
                    // Fallback to manual show
                    showModalManually($modal);
                    return true;
                } catch (error) {
                    console.error('Error opening modal:', error);
                    showModalManually($modal);
                    return false;
                }
            }, 10);
        }

        /**
         * Manually show modal (fallback method)
         * @param {jQuery} $modal - jQuery modal element
         */
        function showModalManually($modal) {
            $modal.addClass('show').css({
                'display': 'block',
                'padding-right': '17px'
            });
            $modal.attr('aria-hidden', 'false').attr('aria-modal', 'true');
            
            if ($('.modal-backdrop').length === 0) {
                $('body').addClass('modal-open').append('<div class="modal-backdrop fade show"></div>');
            }
        }

        /**
         * Safely close a Bootstrap modal
         * @param {jQuery} $modal - jQuery modal element
         */
        function closeModal($modal) {
            if (!$modal || $modal.length === 0) return;

            try {
                if (typeof $.fn.modal !== 'undefined') {
                    $modal.modal('hide');
                } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    const modalInstance = bootstrap.Modal.getInstance($modal[0]);
                    if (modalInstance) {
                        modalInstance.hide();
                    } else {
                        hideModalManually($modal);
                    }
                } else {
                    hideModalManually($modal);
                }
            } catch (error) {
                console.error('Error closing modal:', error);
                hideModalManually($modal);
            }
        }

        /**
         * Manually hide modal (fallback method)
         * @param {jQuery} $modal - jQuery modal element
         */
        function hideModalManually($modal) {
            $modal.removeClass('show').css('display', 'none');
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
        }

        // ============================================
        // Lab Info Modal Handlers
        // ============================================

        /**
         * Handle lab info button clicks - opens modal with lab details
         */
        $(document).on('click', '.view-lab-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const labName = $(this).data('lab-name');
            if (!labName) return;

            const $modal = $('#test-case-details-modal');
            if ($modal.length === 0) {
                console.error('Lab details modal not found');
                return;
            }

            // Update modal content
            $('#modal-lab-title').text(labName);
            $('.lab-info-data').hide();
            $('.lab-group-content').hide();

            const $labInfoData = $('.lab-info-data[data-lab-name="' + labName + '"]');
            const $labGroupContent = $('.lab-group-content[data-lab-name="' + labName + '"]');

            // Inject lab info
            if ($labInfoData.length > 0) {
                $('#lab-info-content').html($labInfoData.html());
            } else {
                $('#lab-info-content').html('<p class="text-muted">' + '{{ __('messages.no_record_found') }}' + '</p>');
            }

            // Show test cases for this lab
            if ($labGroupContent.length > 0) {
                $labGroupContent.show();
            }

            // Open modal
            openModal($modal);
        });

        /**
         * Handle lab details modal close events
         */
        $(document).on('hidden.bs.modal hide.bs.modal', '#test-case-details-modal', function() {
            hideModalManually($(this));
        });

        /**
         * Handle lab details modal close button clicks
         */
        $(document).on('click', '#test-case-details-modal .close-modal-btn, #test-case-details-modal [data-bs-dismiss="modal"]', function() {
            closeModal($('#test-case-details-modal'));
        });

        // ============================================
        // Test Case Payment Handlers
        // ============================================

        /**
         * Handle test case payment button clicks (Pay All / Pay Now)
         */
        $(document).on('click', '.pay-all-lab-btn, .pay-test-case-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Find payment modal (prefer testCasePaymentModal, fallback to paymentModal)
            let $modal = $('#testCasePaymentModal');
            if ($modal.length === 0) {
                $modal = $('#paymentModal');
            }
            
            if ($modal.length === 0) {
                console.error('Payment modal not found');
                return;
            }

            // Store payment trigger flag
            $(this).data('payment-triggered', true);

            // Open modal
            openModal($modal);
        });

        // ============================================
        // Test Case Breakdown Toggle
        // ============================================

        /**
         * Handle test case breakdown toggle (expand/collapse)
         */
        $(document).on('click', '.test-case-header', function() {
            const $breakdown = $(this).siblings('.test-case-breakdown');
            const $chevron = $(this).find('.chevron-icon');
            
            if ($breakdown.length === 0) return;

            if ($breakdown.is(':visible')) {
                $breakdown.slideUp();
                $chevron.css('transform', 'rotate(0deg)');
            } else {
                $breakdown.slideDown();
                $chevron.css('transform', 'rotate(90deg)');
            }
        });
    </script>
@endpush


