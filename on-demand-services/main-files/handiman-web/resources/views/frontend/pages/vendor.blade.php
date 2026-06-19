@extends('frontend.layouts.master')
@php
    $lang = selectedLang();
    $vendor_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::VENDOR_SECTION);
    $vendor = App\Models\Admin\SiteSections::getData($vendor_slug)->first();

    $vendor_app_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::VENDOR_APP_SECTION);
    $vendor_app = App\Models\Admin\SiteSections::getData($vendor_app_slug)->first();
@endphp

@push("css")

@endpush

@section('content')


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Banner
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<section class="banner-section bg_img" data-background="{{ get_image('frontend/images/banner/bg-3.jpg') }}">
    <div class="container home-container">
        <div class="row mb-30-none align-items-center">
            <div class="col-lg-6 col-md-6 col-sm-12 mb-30">
                <div class="banner-thumb-area text-center">
                    <img src="{{ get_image(@$vendor->value->images->banner_image,'site-section') }}" alt="banner">
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 mb-30">
                <div class="banner-content">
                    <span class="section-sub-title"><i class="fas fa-broom"></i>  {{ __(@$vendor->value->language->$lang->heading) }}</span>
                    <h2 class="banner-title">{{ __(@$vendor->value->language->$lang->sub_heading) }}</h2>
                    <p class="mb-2">{{ __(@$vendor->value->language->$lang->details) }}</p>
                    <div class="banner-btn">

                        @if(Auth::guard('vendor')->check())
                            <a href="{{ route('vendors.dashboard') }}" class="btn--base"><i class="las la-user-plus me-1"></i> {{ __("Dashboard") }}</a>
                        @else
                            <a href="{{ route('vendors.register') }}" class="btn--base"><i class="las la-user-plus me-1"></i> {{ __("Register") }}</a>
                            <a href="{{ route('vendors.login') }}" class="btn--base active"><i class="las la-key me-1"></i> {{ __("Login") }} </a>
                        @endif




                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Banner
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Scroll-To-Top
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<a href="#" class="scrollToTop">
    <i class="las la-dot-circle move"></i>
    <span><i class="las la-angle-up"></i></span>
</a>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Scroll-To-Top
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start app section
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<section class="vendor-app-section pt-120">
    <div class="container">
        <div class="row mb-30-none justify-content-center align-items-center">
            <div class="col-xxl-2 col-xl-2 col-lg-1 d-md-none"></div>
            <div class="col-xxl-4 col-xl-4 col-lg-5 col-md-6 mb-30">
                <div class="thumb">
                    <img src="{{ get_image(@$vendor_app->value->images->site_image,'site-section') }}" alt="img">
                </div>
            </div>
            <div class="col-xxl-1 col-xl-1 col-lg-1 d-md-none"></div>
            <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-6 mb-30">
                <div class="content text-sm-center">
                    <h1 class="display-3 fw-bolder mb-10">{{ @$vendor_app->value->language->$lang->title }}</h1>
                    <p>{{ @$vendor_app->value->language->$lang->details }}</p>
                    <div class="download-btn-area align-items-center d-flex justify-content-sm-center pt-20 m-8-none">
                            <a href="{{ @$vendor_app->value->language->$lang->apple_link }}" class="m-8"><img src="{{ get_image(@$vendor_app->value->images->appple_store,'site-section') }}" alt="img"></a>
                            <a href="{{ @$vendor_app->value->language->$lang->google_link }}" class="m-8"><img src="{{ get_image(@$vendor_app->value->images->google_play,'site-section') }}" alt="img"></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End app section
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start feature section
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<section class="feature-section ptb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8 text-center">
                <div class="section-header">
                    <span class="section-sub-title"><i class="fas fa-broom"></i>  {{ __(@$vendor->value->language->$lang->heading) }}</span>
                    <h2 class="section-title"> {{ __("Vendor Features") }} </h2>
                </div>
            </div>
        </div>
        <div class="row justify-content-center mb-40-none">
            @if(isset($vendor->value->items))
                @foreach($vendor->value->items ?? [] as $key => $item)
                    <div class="col-xl-6 col-md-6 col-sm-6 mb-40">
                        <div class="feature-item text-center">
                            <div class="feature-icon">
                                <i class="{{ @$item->language->$lang->icon }}"></i>
                            </div>
                            <div class="feature-content">
                                <h4 class="title">{{ @$item->language->$lang->title }}</h4>
                                <p>{{ @$item->language->$lang->sub_title }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif




        </div>
    </div>
</section>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End feature section
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->



@endsection


@push("script")

@endpush
