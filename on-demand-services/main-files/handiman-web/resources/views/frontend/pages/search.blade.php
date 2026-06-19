@extends('frontend.layouts.master')
@php
    $default = selectedLang();
@endphp
@push("css")

@endpush

@section('content')

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Banner Section
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<section class="banner-section bg-overlay-black-two bg_img" data-background="{{ get_image('frontend/images/banner/banner.webp') }}">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-9 text-center">
                <div class="banner-content">
                    <h2 class="title">{{ __("Order Any Services Anytime") }}</h2>
                    <h3 class="sub-title">{{ __("All in one solution for your services anything.") }}</h3>
                    <form action="{{ route('search') }}" method="GET" class="banner-form">
                        @csrf
                        <div class="row">
                            <div class="col-lg-3 form-group form-group--style">
                                <label class="banner-icon--style"><i class="fas fa-globe-americas"></i></label>
                                <div class="location-select">
                                    <select class="chosen-select locations" id="state_id" name="state">
                                        <option value="">{{ __("Choose State") }}</option>
                                        @foreach ($state as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 form-group form-group--style">
                                <label class="banner-icon--style"><i class="fas fa-globe-americas"></i></label>
                                <div class="location-select">
                                    <select class="chosen-select locations" id="city" name="city">
                                        <option value="">{{ __("Choose city") }}</option>

                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6 form-group">
                                <label class="banner-icon"><button type="submit"> <i class="fas fa-search"></i> </button></label>
                                <input type="text" name="search" placeholder="Find your service here e.g. Ac,Car,Facial...">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Banner Section
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<section class="service-section pt-60">
    <div class="container">
            <div class="row justify-content-center mb-5">
                @forelse ($services as $item)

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
                                <h5 class="price-title text--base"> {{ $item->price }} {{ get_default_currency_code() }}</h5>
                            </div>
                        </a>
                    </div>
                @empty

                    <h3 class="text-center text-danger">{{ __("Opps! No Services Found") }}</h3>
                @endforelse

            </div>

            {{ get_paginate($services) }}


            <br><br>

    </div>
</section>



@endsection


@push("script")
    <script>

        var _token = "{{ csrf_token() }}";

        $(document).on('change', '#state_id', function () {
            var stateId = $(this).val();
            $.ajax({
                url: "{{ route('city-get') }}",
                type: "post",
                data: { _token: _token, id: stateId },
                dataType: 'json',
                success: function (response) {
                    $("#city").html(response);
                    $("#city").trigger("chosen:updated");
                }
            });
        });

    </script>
@endpush
