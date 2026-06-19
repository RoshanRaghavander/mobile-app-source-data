@extends('user.layouts.master')

@section('breadcrumb')
    @include('user.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("user.dashboard"),
        ]
    ], 'active' => __("Order Manage")])
@endsection

@section('content')


<div class="row mb-30-none">
    <div class="col-lg-12 mb-30">
        <div class="service-order-wrapper">
            <div class="service-order-header">
                <div class="title-area">
                    <h5 class="title">{{ __("Order") }} <span>#{{ $transactions->trx_id }}</h5>
                    <p>{{ __("Placed on") }}  {{ date('d-M-Y', strtotime($transactions->created_at)) }}</p>
                </div>
            </div>

            <div class="service-order-item-wrapper">
                @if (@$transactions->status == 2)
                    <div class="order-progress-bar">
                        <div class="order-step complete">
                            <span class="order-label">{{ __("Pending") }}</span>
                            <span class="order-icon"></span>
                            <span class="order-line"></span>
                        </div>
                        <div class="order-step">
                            <span class="order-label">{{ __("Processing") }}</span>
                            <span class="order-icon"></span>
                            <span class="order-line"></span>
                        </div>
                        <div class="order-step">
                            <span class="order-label">{{__("Complete")}}</span>
                            <span class="order-icon"></span>
                            <span class="order-line"></span>
                        </div>
                    </div>
                @elseif(@$transactions->status == 5)
                    <div class="order-progress-bar">
                        <div class="order-step complete">
                            <span class="order-label">{{__("Pending")}}</span>
                            <span class="order-icon"></span>
                            <span class="order-line"></span>
                        </div>
                        <div class="order-step complete">
                            <span class="order-label">{{__("Processing")}}</span>
                            <span class="order-icon"></span>
                            <span class="order-line"></span>
                        </div>
                        <div class="order-step">
                            <span class="order-label">{{__("Complete")}}</span>
                            <span class="order-icon"></span>
                            <span class="order-line"></span>
                        </div>
                    </div>
                @elseif(@$transactions->status == 1)
                    <div class="order-progress-bar">
                        <div class="order-step complete">
                            <span class="order-label">{{__("Pending")}}</span>
                            <span class="order-icon"></span>
                            <span class="order-line"></span>
                        </div>
                        <div class="order-step complete">
                            <span class="order-label">{{__("Processing")}}</span>
                            <span class="order-icon"></span>
                            <span class="order-line"></span>
                        </div>
                        <div class="order-step complete">
                            <span class="order-label">{{__("Complete")}}</span>
                            <span class="order-icon"></span>
                            <span class="order-line"></span>
                        </div>
                    </div>
                @else
                    <div class="order-progress-bar">
                        <div class="order-step complete">
                            <span class="order-label text--danger">{{__("Rejected")}}</span>
                            <span class="order-icon"></span>
                            <span class="order-line"></span>
                        </div>
                        <div class="order-step ">
                            <span class="order-label">{{__("Processing")}}</span>
                            <span class="order-icon"></span>
                            <span class="order-line"></span>
                        </div>
                        <div class="order-step">
                            <span class="order-label">{{__("Complete")}}</span>
                            <span class="order-icon"></span>
                            <span class="order-line"></span>
                        </div>
                    </div>
                @endif
                    @if (@$transactions->status==3)
                        <p class="text-center text--danger">{{ @$transactions->reject_reason }}</p>
                    @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-30">
        <div class="service-order-summary-area">
            <h4 class="header-title">{{ __("Shipping Address") }}</h4>
            <ul class="summary-list">
                <li>{{ __("Name") }}: <span>{{ auth()->user()->full_name }}</span></li>
                <li>{{ __("Address Type") }}: <span>{{ @$transactions->details->address_type}}</span></li>
                <li>{{ __("Schedule Date") }}: <span>{{ @$transactions->details->schedule_date}}</span></li>
                <li>{{ __("Schedule Time") }}: <span>{{ @$transactions->details->schedule_time}}</span></li>
                <li>{{ __("Address") }}: <span>{{ @$transactions->details->address}}</span></li>
                <li>{{ __("Phone") }}: <span>{{ @$transactions->details->phone}}</span></li>
            </ul>
        </div>
    </div>

    <div class="col-lg-6 mb-30">
        <div class="service-order-summary-area">
            <h4 class="header-title">{{ __("Total Summary") }}</h4>
            <ul class="summary-list">
                <li>{{ __("Subtotal") }}: <span>{{ @$transactions->request_amount }}  {{ get_default_currency_code() }}</span></li>
                <li>{{ __("Charge") }}: <span>{{ @$transactions->total_charge }} {{ get_default_currency_code() }}</span></li>
                <li>{{ __("Discount") }}: <span>{{ @$transactions->discount }} {{ get_default_currency_code() }}</span></li>
                <li>{{ __("Total") }}: <span> {{ get_amount(@$transactions->payable,$transactions->currency->currency_code ?? get_default_currency_code()) }}</span></li>
                @if ($transactions->payment_gateway_currency_id)
                    <li>{{ __("Payment Method") }}:
                        <span class="text-warning">{{ @$transactions->currency->name  }}</span>
                    </li>
                @endif
                <li class="payment-method-title">{{ __("Payment Type") }}:
                    @if ($transactions->details->payment_type == "cash_on_delivery")
                        <span class="text-warning"> {{ __("Cash On Delivery") }} </span>

                    @else
                        @if ($transactions->payment_gateway_currency_id)
                            <span class="text-warning">{{ __("Online Payment")  }}</span>
                        @else
                            <span class="text-warning"> {{ __("My Wallet") }} </span>
                        @endif
                    @endif
                </li>

            </ul>
        </div>
    </div>
</div>

@endsection

