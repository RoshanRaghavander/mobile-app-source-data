@extends('user.layouts.master')

@section('breadcrumb')
    @include('user.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("user.dashboard"),
        ]
    ], 'active' => __("Delivery")])
@endsection

@section('content')


    <div class="dashboard-area mt-10">
        <div class="dashboard-header-wrapper">
            <h3 class="title">{{ $page_title }}</h3>
        </div>
    </div>
    <div class="dashboard-list-area mt-20">
        <div class="dashboard-list-wrapper">

            @forelse (@$pickup_orders as $item)
                <div class="dashboard-list-item-wrapper">
                    <div class="dashboard-list-item sent">
                        <div class="dashboard-list-left">
                            <div class="dashboard-list-user-wrapper">
                                <div class="dashboard-list-user-icon">
                                    <i class="las la-arrow-down"></i>
                                </div>
                                <div class="dashboard-list-user-content">
                                    <h4 class="title">{{ @$item->trx_id }} <span class="text--warning h5">{{ @$item->currency->name }}</span></h4>
                                    <span class="{{ @$item->stringStatus->class }}">{{ @$item->stringStatus->value }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="dashboard-list-right">
                            <h4 class="main-money">{{ get_amount(@$item->request_amount,get_default_currency_code()) }}</h4>
                            <h6 class="exchange-money text--warning fw-bold">{{ get_amount(@$item->payable,$item->currency->currency_code ?? get_default_currency_code()) }} </h6>
                        </div>
                    </div>



                    <div class="preview-list-wrapper">

                        @foreach (@$item->details->order_details ?? [] as $key => $delivery)
                            <div class="preview-list-item">
                                <ul class="delivery-log-list-ul">
                                    <li>{{ __("Name") }}: <span>{{ @$delivery->name }}</span></li>
                                    <li>{{ __("Brand Name") }}: <span>{{ @$delivery->brand_name }}</span></li>
                                    <li>{{ __("Size") }}: <span>{{ @$delivery->size }}</span></li>
                                    <li>{{ __("Price") }}: <span>{{ @$delivery->price }}</span></li>
                                    <li>{{ __("Quantity") }}: <span>{{ @$delivery->quantity }}</span></li>
                                    <li>{{ __("Shop") }}: <span>{{ @$delivery->shop }}</span></li>
                                    <li>{{ __("Shop Address") }}: <span>{{ @$delivery->shop_address }}</span></li>
                                    <li>{{ __("Details") }}: <span>{{ @$item->details->details }}</span></li>

                                </ul>
                            </div>
                        @endforeach


                        <div class="preview-list-item">
                            <div class="preview-list-left">
                                <div class="preview-list-user-wrapper">
                                    <div class="preview-list-user-icon">
                                        <i class="las la-history"></i>
                                    </div>
                                    <div class="preview-list-user-content">
                                        <span>{{ __('Schedule Date & Time') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="preview-list-right">
                                <span>{{ @$item->details->schedule_time }}</span>,
                                <span>{{ @$item->details->schedule_date }}</span>
                            </div>
                        </div>
                        <div class="preview-list-item">
                            <div class="preview-list-left">
                                <div class="preview-list-user-wrapper">
                                    <div class="preview-list-user-icon">
                                        <i class="las la-user-tag"></i>
                                    </div>
                                    <div class="preview-list-user-content">
                                        <span>{{ __("Name") }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="preview-list-right">
                                <span><span>{{ @$item->details->name }}</span></span>
                            </div>
                        </div>
                        <div class="preview-list-item">
                            <div class="preview-list-left">
                                <div class="preview-list-user-wrapper">
                                    <div class="preview-list-user-icon">
                                        <i class="las la-phone"></i>
                                    </div>
                                    <div class="preview-list-user-content">
                                        <span>{{ __("Phone") }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="preview-list-right">
                                <span><span>{{ @$item->details->phone }}</span></span>
                            </div>
                        </div>
                        <div class="preview-list-item">
                            <div class="preview-list-left">
                                <div class="preview-list-user-wrapper">
                                    <div class="preview-list-user-icon">
                                        <i class="las la-map-marker-alt"></i>
                                    </div>
                                    <div class="preview-list-user-content">
                                        <span>{{ __("Address Type") }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="preview-list-right">
                                <span><span>{{ @$item->details->address_type  }}</span></span>
                            </div>
                        </div>
                        <div class="preview-list-item">
                            <div class="preview-list-left">
                                <div class="preview-list-user-wrapper">
                                    <div class="preview-list-user-icon">
                                        <i class="las la-map-marker-alt"></i>
                                    </div>
                                    <div class="preview-list-user-content">
                                        <span>{{ __("Address") }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="preview-list-right">
                                <span><span>{{ @$item->details->address  }}</span></span>
                            </div>
                        </div>
                        <div class="preview-list-item">
                            <div class="preview-list-left">
                                <div class="preview-list-user-wrapper">
                                    <div class="preview-list-user-icon">
                                        <i class="las la-map-marker-alt"></i>
                                    </div>
                                    <div class="preview-list-user-content">
                                        <span>{{ __("Landmark") }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="preview-list-right">
                                <span><span>{{ @$item->details->landmark  }}</span></span>
                            </div>
                        </div>
                        <div class="preview-list-item">
                            <div class="preview-list-left">
                                <div class="preview-list-user-wrapper">
                                    <div class="preview-list-user-icon">
                                        <i class="las la-map-marker-alt"></i>
                                    </div>
                                    <div class="preview-list-user-content">
                                        <span>{{ __("Delivery Short Address") }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="preview-list-right">
                                <span><span>{{ @$item->details->shortaddress  }}</span></span>
                            </div>
                        </div>
                        <div class="preview-list-item">
                            <div class="preview-list-left">
                                <div class="preview-list-user-wrapper">
                                    <div class="preview-list-user-icon">
                                        <i class="las la-map-marker-alt"></i>
                                    </div>
                                    <div class="preview-list-user-content">
                                        <span>{{ __("Delivery Full Address") }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="preview-list-right">
                                <span><span>{{ @$item->details->fulladdress  }}</span></span>
                            </div>
                        </div>
                        <div class="preview-list-item">
                            <div class="preview-list-left">
                                <div class="preview-list-user-wrapper">
                                    <div class="preview-list-user-icon">
                                        <i class="las la-phone"></i>
                                    </div>
                                    <div class="preview-list-user-content">
                                        <span>{{ __("Delivery Phone") }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="preview-list-right">
                                <span><span>{{ @$item->details->delivery_phone  }}</span></span>
                            </div>
                        </div>

                        <div class="preview-list-item">
                            <div class="preview-list-left">
                                <div class="preview-list-user-wrapper">
                                    <div class="preview-list-user-icon">
                                        <i class="las la-coins"></i>
                                    </div>
                                    <div class="preview-list-user-content">
                                        <span>{{ __('Payment Type') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="preview-list-right">
                                @if ($item->details->payment_type == "cash_on_delivery")
                                    <span> {{ __("Cash On Delivery") }} </span>

                                @else
                                    @if ($item->payment_gateway_currency_id)
                                        <span>{{ $item->currency->name  }}</span>
                                    @else
                                        <span> {{ __("My Wallet") }} </span>
                                    @endif
                                @endif
                                {{-- <span>{{ strtoupper(str_replace('_', ' ', @$item->details->payment_type)); }} </span> --}}
                            </div>
                        </div>

                        <div class="preview-list-item">
                            <div class="preview-list-left">
                                <div class="preview-list-user-wrapper">
                                    <div class="preview-list-user-icon">
                                        <i class="las la-coins"></i>
                                    </div>
                                    <div class="preview-list-user-content">
                                        <span>{{ __("Subtotal") }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="preview-list-right">
                                <span>{{ $item->request_amount ?? ''  }} {{ get_default_currency_code() }}</span>
                            </div>
                        </div>

                        <div class="preview-list-item">
                            <div class="preview-list-left">
                                <div class="preview-list-user-wrapper">
                                    <div class="preview-list-user-icon">
                                        <i class="las la-battery-half"></i>
                                    </div>
                                    <div class="preview-list-user-content">
                                        <span>{{ __("Charge") }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="preview-list-right">
                                <span>{{ $item->total_charge?? ''  }} {{ get_default_currency_code() }}</span>
                            </div>
                        </div>

                        {{-- <div class="preview-list-item">
                            <div class="preview-list-left">
                                <div class="preview-list-user-wrapper">
                                    <div class="preview-list-user-icon">
                                        <i class="las la-exchange-alt"></i>
                                    </div>
                                    <div class="preview-list-user-content">
                                        <span>{{ __("Rate") }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="preview-list-right">
                                <span>1 {{ get_default_currency_code() }} = {{ get_amount(@$item->currency->rate ?? 1,@$item->currency->currency_code ?? get_default_currency_code()) }}</span>
                            </div>
                        </div> --}}


                        <div class="preview-list-item">
                            <div class="preview-list-left">
                                <div class="preview-list-user-wrapper">
                                    <div class="preview-list-user-icon">
                                        <i class="las la-money-check-alt"></i>
                                    </div>
                                    <div class="preview-list-user-content">
                                        <span>{{ __("Total Payable") }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="preview-list-right">
                                <span class="text--base last">{{ get_amount(@$item->payable,@$item->currency->currency_code ?? get_default_currency_code()) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-primary text-center">
                    {{ __("No Record Found!") }}
                </div>
            @endforelse
        </div>

        {{ get_paginate($pickup_orders) }}
    </div>




@endsection



@push('script')
    <script>



    </script>
@endpush
