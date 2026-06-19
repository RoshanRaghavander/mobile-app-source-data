@extends('frontend.layouts.master')
@php
    $default = selectedLang();
@endphp

@push("css")

@endpush

@section('content')


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    start Cart-menu
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
@include('frontend.partials.cart')
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Cart-menu
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start bdt-scrollnav
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="bdt-scrollnav-fixed-yes" id="bdt-navbar">
    <div class="container-fluid">
        <div class="bdt-scrollnav bdt-navbar-container bdt-navbar-transparent bdt-navbar bdt-position-bottom-center bdt-position-z-index">
            <div class="bdt-navbar-nav">
                <ul class="bdt-navbar-nav nav nav-pills" data-bdt-scrollspy-nav="closest: li; scroll: true; offset: 200;">
                    @foreach ($categories as $item)
                        <li class="nav-item"> <a class="nav-link" href="#{{ $item->slug }}"> <i class="las la-dot-circle"></i> {{ $item->name }} </a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End bdt-scrollnav
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start service
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


@forelse ($categories as $category)
    <section class="service-section pt-60" id="{{ $category->slug }}">
        <div class="container">
            <div class="service-title mb-30">
                <h3 class="title"><i class="las la-dot-circle text--base"></i> {{ $category->name }}</h3>
            </div>
            <div class="row justify-content-center mb-30-none">
                @php
                    $services = DB::table('vendor_services')->where('category_id',$category->id)->where('status',1)->limit(4)->get();
                @endphp

                @foreach ($services as $item)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-30">
                        <a href="{{ route('service.details',$item->id) }}" class="service-item">
                            <div class="service-thumb">
                                <img src="{{ get_image($item->thumbnail,'service') }}" alt="service">
                            </div>
                            @php
                                $vendor = DB::table('vendors')->where('id',$item->vendor_id)->first();
                            @endphp
                            <div class="service-content">
                                <div class="title-area">
                                    <i class="fas fa-dot-circle"></i>
                                    <div class="title-wrapper">
                                        <h6 class="title">{{ $item->service_name }}</h6>
                                        <span> {{ $item->item }}</span>
                                        <h5 class="vendor-name"> {{ $vendor->firstname }} {{ $vendor->lastname }}</h5>
                                    </div>
                                </div>
                                <h6 class="price-title text--base">{{ $item->price }} {{ get_default_currency_code() }}</h6>
                            </div>
                        </a>
                    </div>
                @endforeach

            </div>
            @php
                $services_all = DB::table('vendor_services')->where('category_id',$category->id)->where('status',1)->get();
            @endphp

                <div class="sub-service-area mt-40">
                    <h3 class="main-title"> {{ __("All") }} {{ $category->name }} {{ __("Services") }}</h3>
                    <ul class="sub-service">
                        @foreach ($services_all as $service)
                            <li><a href="{{ route('service.details',$service->id) }}"><i class="fas fa-dot-circle"></i> {{ $service->service_name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
    </section>

@empty
    <div class="no-data ptb-120">
        <div class="container text-center">
            <span>{{ __("Services Not Found") }}</span>
        </div>
    </div>
@endforelse

        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
            End service
        ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->



@endsection
