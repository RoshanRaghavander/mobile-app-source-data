@extends('frontend.layouts.master')

@push("css")

@endpush

@section('content')

@php
 $current_url = URL::current();
@endphp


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
<div class="add-header-gap pt-80 pb-40">
    <div class="container-fluid">
        <div class="service-details-nav-btn-area">
            <div class="service-details-nav-btn-wrapper">
                <ul class="service-details-nav-btn-list">
                    <li>
                        <a href="{{ route('service.details',$services->id) }}"><i class="fas fa-tv me-1"></i> {{ __("Overview") }}</a>
                    </li>
                    <li>
                        <a class="@if ($current_url == url('service/review',$services->id)) active @endif"><i class="fab fa-rocketchat me-1"></i> {{ __("Review") }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End bdt-scrollnav
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Overview Sention
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="review-section pt-30 pb-100">
    <div class="container">
        <div class="row mb-30-none">
            <div class="col-lg-8 col-md-6 col-sm-12 mb-30">
                <div class="product-detail-content-box review">
                    <div class="product-review-item-wrapper">
                        @forelse (@$service_reviews as $review)
                            <div class="product-review-item">
                                <div class="thumb-wrapper">
                                    @php
                                        $user = DB::table('users')->where('id',$review->user_id)->first();
                                    @endphp
                                    <div class="thumb">
                                        <img src="{{ auth()->user()->userImage }}" alt="img">
                                    </div>
                                    <div class="thumb-content">
                                        <h5 class="title">{{ @$user->firstname }} {{ @$user->lastname }}</h5>
                                        <div class="review-date-area">
                                            <span><i class="las la-history"></i> {{ \Carbon\Carbon::parse($review->date)->format('j F, Y') }}</span>
                                        </div>
                                        <p class="review-p-text"> {{ @$review->review ?? 'N/A' }} </p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <span class="text-center mb-4"> {{ __("Nothing Any Review") }} </span>
                        @endforelse

                    </div>
                    <form action="{{ route("service.review.save") }}" method="POST" class="product-review-form">
                        @csrf
                        <div class="row justify-content-center mb-10-none">
                            <input type="hidden" name="service_id" value="{{ @$services->id }}">
                            <div class="form-group">
                                <label>{{ __("Write Your Impression") }}</label>
                                <textarea class="form--control" name="review" placeholder="Type..." required></textarea>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn--base mt-10"> {{ __("Send Review") }} <i class="las la-paper-plane ms-2"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


            @include('frontend.partials.service-details-card')



        </div>
    </div>
</div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Overview Sention
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->






@endsection


@push("script")
    <script>

    </script>
@endpush
