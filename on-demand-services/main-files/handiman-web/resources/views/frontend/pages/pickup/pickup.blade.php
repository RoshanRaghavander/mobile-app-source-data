@extends('frontend.layouts.master')
@php
    $defualt = get_default_language_code()??'en';
@endphp
@push("css")

@endpush

@section('content')



<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start pickup
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="pickup-all-wrapper">
    <div class="add-header-gap pt-80 pb-40">
        <div class="container">
            <div class="pickup-add-title-wrapper">
                <h3 class="title mb-0">{{ __("PICK UP SERVICE") }}</h3>
                <button class="btn--base pickup-add-btn">{{ __("Add") }} <i class="fas fa-plus-circle ms-1"></i></button>
            </div>
        </div>
    </div>
    <div class="pickup-section pt-50 pb-120">
        <div class="container">
            <div class="row justify-content-center mb-30-none">
                <form action="{{ route('pickup.save') }}" method="post">
                    @csrf
                    <div class="col-lg-12 mb-30 pickup-clone-form">
                        <div class="pickup-wrapper">
                            <div class="pickup-title-wrapper">
                                <div class="icon-wrapper">
                                    <i class="fas fa-shopping-bag"></i>
                                    <h4 class="title">{{ __("Products") }}</h4>
                                </div>
                                <button class="pickup-delete-bin"><i class="fas fa-eraser"></i></button>
                            </div>
                            <div class="pickup-form">

                                <div class="row">
                                    <div class="col-lg-4 form-group">
                                        <label>{{ __("Name") }} <span class="text--base">*</span></label>
                                        <input type="text" class="form-control form--control" name="name[]" placeholder="{{ __("Enter") }}" required >
                                    </div>
                                    <div class="col-lg-4 form-group">
                                        <label>{{ __("Quantity") }} <span class="text--base">*</span></label>
                                        <input type="number" class="form-control form--control" name="quantity[]" placeholder="{{ __("Quantity") }}" required>
                                    </div>
                                    <div class="col-lg-4 form-group">
                                        <label>{{ __("KG") }} <span class="text--base">*</span></label>
                                        <input type="number" class="form-control form--control" name="kg[]" placeholder="{{ __("KG") }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="results"></div>
                    <div class="col-lg-12 mb-30">
                        <div class="pickup-wrapper">
                            <div class="pickup-form">
                                <div class="row">
                                    <div class="col-lg-12 form-group">
                                        <label>{{ __("Additional Note") }}</label>
                                        <textarea class="form--control" name="details" placeholder="{{ __("Type..") }}"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 mb-30 m-auto">
                        <button type="submit" class="btn--base w-100">{{ __("Proceed") }} <i class="las la-angle-right"></i></button>
                    </div>
                </form>


            </div>
        </div>
    </div>
</div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End pickup
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

@endsection


@push("script")

@endpush
