@extends('admin.layouts.master')

@push('css')

@endpush

@section('page-title')
    @include('admin.components.page-title',['title' => __($page_title)])
@endsection

@section('breadcrumb')
    @include('admin.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("admin.dashboard"),
        ]
    ], 'active' => __("Fees & Charges")])
@endsection

@section('content')

    <div class="custom-card mb-10">
        <div class="card-header">
            {{-- <h6 class="title">{{ $item->title ?? "" }}</h6> --}}
        </div>
        <div class="card-body">
            <form class="card-form" method="POST" action="{{ setRoute('admin.trx.settings.pickup.delivery.update' )}}">
                @csrf
                @method("PUT")
                <input type="hidden" value="{{ @$pickup_delivery_charge->id }}" name="charge_id">
                <div class="row">

                    <div class="col-xl-6 col-lg-6 mb-10">
                        <div class="custom-inner-card">
                            <div class="card-inner-header">
                                <h5 class="title">{{ __("User Pickup Charge") }}</h5>
                            </div>
                            <div class="card-inner-body">
                                <div class="row">

                                    <div class="col-xxl-12 col-xl-6 col-lg-6 form-group">
                                        <label>{{ __("Fixed Charge") }}</label>
                                        <div class="input-group">
                                            <input type="text" class="form--control number-input" value="{{ @$pickup_delivery_charge->pickup_fixed_charge }}" name="pickup_fixed_charge">
                                            <span class="input-group-text">{{ get_default_currency_code($default_currency) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-6 mb-10">
                        <div class="custom-inner-card">
                            <div class="card-inner-header">
                                <h5 class="title">{{ __("User Delivery Charge") }}</h5>
                            </div>
                            <div class="card-inner-body">
                                <div class="row">
                                    <div class="col-xxl-12 col-xl-6 col-lg-6 form-group">
                                        <label>{{ __("Fixed Charge") }}</label>
                                        <div class="input-group">
                                            <input type="text" class="form--control number-input" value="{{ @$pickup_delivery_charge->delivery_fixed_charge }}" name="delivery_fixed_charge">
                                            <span class="input-group-text">{{ get_default_currency_code($default_currency) }}</span>
                                        </div>
                                    </div>
                                    <div class="col-xxl-12 col-xl-6 col-lg-6 form-group">
                                        <label>{{ __("Percent Charge") }}</label>
                                        <div class="input-group">
                                            <input type="text" class="form--control number-input" value="{{ @$pickup_delivery_charge->delivery_percent_charge }}" name="delivery_percent_charge">
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>


                    </div>
                </div>

                <div class="row mb-10-none">
                    <div class="col-xl-12 col-lg-12 form-group">
                        @include('admin.components.button.form-btn',[
                            'text'          => "Update",
                            'class'         => "w-100 btn-loading",
                            'permission'    => "admin.trx.settings.charges.update",
                        ])
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card-header bg-white">
        <h6 class="title">{{ __("Service Fees & Charge") }}</h6>
    </div>
    @foreach ($ServiceFeesCharge as $item)

        <div class="custom-card mb-10">

            <div class="card-body">
                <form class="card-form" method="POST" action="{{ setRoute('admin.trx.settings.charges.update')}}">
                    @csrf
                    @method("PUT")
                    <input type="hidden" value="{{ $item->category->id }}" name="service_cat_id">
                    <div class="row">
                        <div class="col-xl-4 col-lg-4 mb-10">
                            <div class="custom-inner-card">
                                <div class="card-inner-header">
                                    <h5 class="title">{{ __("Category") }}</h5>
                                </div>
                                <div class="card-inner-body h-75">
                                    <div class="d-flex align-items-center justify-content-center h-100">
                                        <h2 class="mb-0">{{ $item->category->name }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 mb-10">
                            <div class="custom-inner-card">
                                <div class="card-inner-header">
                                    <h5 class="title">{{ __("Vendor Charge") }}</h5>
                                </div>
                                <div class="card-inner-body">
                                    <div class="row">
                                        <div class="col-xxl-12 col-xl-6 col-lg-6 form-group">
                                            <label>{{ __("Fixed Charge") }}</label>
                                            <div class="input-group">
                                                <input type="text" class="form--control number-input" value="{{ $item->vendor_fixed_charge }}" name="vendor_fixed_charge">
                                                <span class="input-group-text">{{ get_default_currency_code($default_currency) }}</span>
                                            </div>
                                        </div>
                                        <div class="col-xxl-12 col-xl-6 col-lg-6 form-group">
                                            <label>{{ __("Percentage Charge") }}</label>
                                            <div class="input-group">
                                                <input type="text" class="form--control number-input" value="{{$item->vendor_percent_charge}}" name="vendor_percent_charge">
                                                <span class="input-group-text">{{ get_default_currency_code($default_currency) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 mb-10">
                            <div class="custom-inner-card">
                                <div class="card-inner-header">
                                    <h5 class="title">{{ __("User Charge") }}</h5>
                                </div>
                                <div class="card-inner-body">
                                    <div class="row">
                                        <div class="col-xxl-12 col-xl-6 col-lg-6 form-group">
                                            <label>{{ __("Fixed Charge") }}</label>
                                            <div class="input-group">
                                                <input type="text" class="form--control number-input" value="{{$item->user_fixed_charge}}" name="user_fixed_charge">
                                                <span class="input-group-text">{{ get_default_currency_code($default_currency) }}</span>
                                            </div>
                                        </div>
                                        <div class="col-xxl-12 col-xl-6 col-lg-6 form-group">
                                            <label>{{ __("Percentage Charge") }}</label>
                                            <div class="input-group">
                                                <input type="text" class="form--control number-input" value="{{ $item->user_percent_charge}}" name="user_percent_charge">
                                                <span class="input-group-text">{{ get_default_currency_code($default_currency) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-10-none">
                        <div class="col-xl-12 col-lg-12 form-group">
                            @include('admin.components.button.form-btn',[
                                'text'          => "Update",
                                'class'         => "w-100 btn-loading",
                                'permission'    => "admin.trx.settings.charges.update",
                            ])
                        </div>
                    </div>
                </form>
            </div>
        </div>

    @endforeach

@endsection

@push('script')

@endpush
