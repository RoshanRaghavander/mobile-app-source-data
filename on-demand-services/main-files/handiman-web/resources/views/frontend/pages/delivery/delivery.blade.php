@extends('frontend.layouts.master')
@php
    $defualt = get_default_language_code()??'en';
@endphp
@push("css")

@endpush

@section('content')



<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start delivery
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="pickup-all-wrapper">
    <div class="add-header-gap pt-80 pb-40">
        <div class="container">
            <div class="pickup-add-title-wrapper">
                <h3 class="title mb-0">{{ __("DELIVERY SERVICE") }}</h3>
                <button class="btn--base pickup-add-btn">{{ __("Add") }} <i class="fas fa-plus-circle ms-1"></i></button>
            </div>
        </div>
    </div>
    <div class="delivery-section pt-50 pb-120">
        <div class="container">
            <form action="{{ route('delivery.save') }}" method="post" class="pickup-form">
                @csrf
                <div class="row justify-content-center mb-30-none">
                    <div class="col-lg-12 mb-30 pickup-clone-form">
                        <div class="pickup-wrapper">
                            <div class="pickup-title-wrapper">
                                <div class="icon-wrapper">
                                    <i class="fas fa-shopping-bag"></i>
                                    <h4 class="title">{{ __("Order Item") }}</h4>
                                </div>
                                <button class="pickup-delete-bin"><i class="fas fa-eraser"></i></button>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-3 form-group">
                                    <label>{{ __("Item Name") }} <span class="text--base">*</span></label>
                                    <input type="text" class="form-control form--control" name="name[]" value="" placeholder="{{ __("Item Name") }}" required>
                                </div>
                                <div class="col-lg-3 col-md-3 form-group">
                                    <label>{{ __("Brand Name") }} ({{ __("If Any") }})</label>
                                    <input type="text" class="form-control form--control" name="brand_name[]" placeholder="{{ __("Brand Name") }}">
                                </div>
                                <div class="col-lg-3 col-md-3 form-group">
                                    <label>{{ __("Size") }} ({{ __("If Any") }})</label>
                                    <input type="text" class="form-control form--control" name="size[]" placeholder="{{ __("Size") }}">
                                </div>
                                <div class="col-xl-3 col-lg-3 form-group">
                                    <label>{{ __("Possible Price") }}</label>
                                    <div class="input-group">
                                        <input type="number" name="price[]" class="form--control" placeholder="{{ __("Amount") }}">
                                        <div class="input-group-text">{{ get_default_currency_code() }}</div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 form-group">
                                    <label>{{ __("Quantity") }} <span class="text--base">*</span></label>
                                    <input type="number" class="form-control form--control" name="quantity[]" placeholder="{{ __("Quantity") }}" required>
                                </div>
                                <div class="col-lg-4 col-md-4 form-group">
                                    <label>{{ __("Preferred Shop") }}</label>
                                    <input type="text" class="form-control form--control" name="shop[]" placeholder="{{ __("Shop") }}">
                                </div>
                                <div class="col-lg-4 col-md-4 form-group">
                                    <label>{{ __("Shop Address") }}</label>
                                    <input type="text" class="form-control form--control" name="shop_address[]" placeholder="{{ __("Address") }}">
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="results"></div>
                    <div class="col-lg-12 mb-30">
                        <div class="pickup-wrapper">
                            <form class="pickup-form">
                                <div class="row">
                                    <div class="col-lg-12 form-group">
                                        <label>{{ __("Additional Note") }}</label>
                                        <textarea class="form--control" name="details" placeholder="{{ __("Type..") }}"></textarea>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-8 mb-30">
                        <button type="submit" class="btn--base w-100">{{ __("Proceed") }} <i class="las la-angle-right"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End delivery
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


@endsection


