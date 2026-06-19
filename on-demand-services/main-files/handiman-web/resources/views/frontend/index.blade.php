@extends('frontend.layouts.master')
@php
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp


@section('content')

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Banner Section
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
@include('frontend.partials.banner-section')



<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Banner Section
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Category Section
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
@include('frontend.partials.category-section')


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Category Section
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Service Section
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<section class="service-section pt-120">
    <div class="container">
        <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
              <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">{{ __("Recommended") }}</button>
              <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">{{ __("Trending") }}</button>
            </div>
          </nav>
          <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="service-item-area mt-20">
                    <div class="row mb-30-none">
                        @forelse (@$recommended_service as $item)
                            <div class="col-lg-3 col-md-6 col-sm-6 mb-30">
                                <a href="{{ route('service.details',$item->id) }}" class="service-item">
                                    <div class="service-thumb">
                                        <img src="{{ get_image(@$item->thumbnail,'service') }}" alt="thumbnail">
                                    </div>
                                    @php
                                        $vendor = DB::table('vendors')->where('id',$item->vendor_id)->first();
                                    @endphp
                                    <div class="service-content">
                                        <div class="title-area">
                                            <i class="fas fa-dot-circle"></i>
                                            <div class="title-wrapper">
                                                <h6 class="title">{{ @$item->service_name }}</h6>
                                                <span>{{ @$item->item  }}</span>
                                                <h5 class="vendor-name"> {{ $vendor->firstname }} {{ $vendor->lastname }}</h5>

                                            </div>
                                        </div>
                                        <h6 class="price-title text--base">{{ @$item->price }} {{ get_default_currency_code() }}</h6>
                                    </div>
                                </a>
                            </div>
                            @empty
                                <span class="text-center my-3"> {{ __("Services Not Found") }} </span>
                            @endforelse


                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                <div class="service-item-area mt-20">
                    <div class="row mb-30-none">
                        @forelse ($trending_service as $item)
                            <div class="col-lg-3 col-md-6 col-sm-6 mb-30">
                                <a href="{{ route('service.details',$item->id) }}" class="service-item">
                                    <div class="service-thumb">
                                        <img src="{{ get_image(@$item->thumbnail,'service') }}" alt="thumbnail">
                                    </div>
                                    @php
                                        $vendor = DB::table('vendors')->where('id',$item->vendor_id)->first();
                                    @endphp
                                    <div class="service-content">
                                        <div class="title-area">
                                            <i class="fas fa-dot-circle"></i>
                                            <div class="title-wrapper">
                                                <h6 class="title">{{ @$item->service_name }}</h6>
                                                <span>{{ @$item->item }}</span>
                                                <h5 class="vendor-name"> {{ $vendor->firstname }} {{ $vendor->lastname }}</h5>
                                            </div>
                                        </div>
                                        <h6 class="price-title text--base">{{ @$item->price }} {{ get_default_currency_code() }} </h6>
                                    </div>
                                </a>
                            </div>
                            @empty
                                <span class="text-center my-3"> {{ __("Services Not Found") }} </span>
                            @endforelse
                    </div>
                </div>
            </div>
          </div>
    </div>
</section>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Service Section
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Category Section
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

@foreach ($category_home as $key => $item)
    <section class="service-section pt-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8 text-center">
                    <div class="section-header">
                        @if ($key==0)
                            <span class="section-sub-title"><i class="fas fa-broom"></i>  {{ __("Home") }} </span>
                        @endif

                        <h2 class="section-title"> {{ $item->name }}</h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center mb-30-none">
                @php
                    $cat_wise_ser = DB::table('vendor_services')->where('category_id',$item->id)->where('status',1)->limit(4)->get();
                @endphp
                @foreach ($cat_wise_ser as $row)
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-30">
                        <a href="{{ route('service.details',@$row->id) }}" class="service-item">
                            <div class="service-thumb">
                                <img src="{{ get_image(@$row->thumbnail,'service') }}" alt="thumbnail">
                            </div>
                            <div class="service-content">
                                <div class="title-area">
                                    <i class="fas fa-dot-circle"></i>
                                    @php
                                        $vendor = DB::table('vendors')->where('id',$row->vendor_id)->first();
                                    @endphp
                                    <div class="title-wrapper">
                                        <h6 class="title">{{ @$row->service_name }}</h6>
                                        <span>{{ @$row->item }}</span>
                                        <h5 class="vendor-name"> {{ $vendor->firstname }} {{ $vendor->lastname }}</h5>
                                    </div>
                                </div>
                                <h6 class="price-title text--base">{{ @$row->price }} {{ get_default_currency_code() }}</h6>
                            </div>
                        </a>
                    </div>
                @endforeach

            </div>
        </div>
    </section>
@endforeach

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
 Category service
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->



 @foreach ($page_section->sections ?? [] as $item)
    @if ($item->section->key == 'how-to-work-section')
        @include('frontend.partials.how-work-section')

    @elseif ($item->section->key == 'about-section')
        @include('frontend.partials.about')

    @elseif ($item->section->key == 'faq-section')
        @include('frontend.partials.faq')

    @elseif ($item->section->key == 'testimonials-section')
        @include('frontend.partials.testimonial')

    @elseif ($item->section->key == 'team-section')
        @include('frontend.partials.teams')

    @elseif ($item->section->key == 'blog-section')
        @include('frontend.partials.blog-section')

    @endif
@endforeach


@endsection

@push("script")
    <script>
        var _token = "{{ csrf_token() }}";
        $(document).on('change', '#state', function () {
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
