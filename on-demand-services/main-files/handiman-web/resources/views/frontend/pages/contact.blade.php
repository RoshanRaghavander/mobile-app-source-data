@extends('frontend.layouts.master')
@php
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp

@push("css")

@endpush

@section('content')




<div class="empty-gap pt-120"></div>

<section class="contact-section pt-50 pb-120">
    <div class="container">
        <div class="contact-wrapper">
            <div class="contact-area">
                <div class="row m-0">
                    <div class="col-xl-6 col-lg-6 p-0">
                        <div class="contact-info-item-area bg_img" data-background="{{ get_image('frontend/images/banner/banner.webp') }}">
                            <div class="contact-info-item-inner mb-30-none">
                                <div class="contact-info-header mb-30">
                                    <h3 class="header-title">{{ strtoupper(@$contacts->value->language->$default->heading ?? $contacts->value->language->$default_lang->heading) }}</h3>
                                    <p>{{ @$contacts->value->language->$default->sub_heading }}</p>
                                </div>
                                <div class="contact-info-item d-flex flex-wrap align-items-center mb-40">
                                    <div class="contact-info-icon">
                                        <i class="fas fa-map-marked-alt"></i>
                                    </div>
                                    <div class="contact-info-content">
                                        <h3 class="title">{{ __("Address") }}</h3>
                                        <p>{{ @$contacts->value->language->$default->address ?? $contacts->value->language->$default_lang->address }}</p>
                                    </div>
                                </div>
                                <div class="contact-info-item d-flex flex-wrap align-items-center mb-40">
                                    <div class="contact-info-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="contact-info-content">
                                        <h3 class="title">{{ __("Email Address") }}</h3>
                                        <p>{{ @$contacts->value->language->$default->email ?? $contacts->value->language->$default_lang->email }}</p>
                                    </div>
                                </div>
                                <div class="contact-info-item d-flex flex-wrap align-items-center mb-40">
                                    <div class="contact-info-icon">
                                        <i class="fas fa-phone-volume"></i>
                                    </div>
                                    <div class="contact-info-content">
                                        <h3 class="title">{{ __("Phone Number") }}</h3>
                                        <p>{{ @$contacts->value->language->$default->phone ?? $contacts->value->language->$default_lang->phone }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 p-0">
                        <div class="contact-form-area">
                            <h3 class="title">{{ strtoupper(@$contacts->value->language->$default->heading_two ?? $contacts->value->language->$default_lang->heading_two) }}</h3>
                            <p>{{ @$contacts->value->language->$default->sub_heading_two ?? $contacts->value->language->$default_lang->sub_heading_two }}</p>
                            <form class="contact-form">
                                @csrf
                                <div class="row justify-content-center mb-10-none">
                                    <div class="col-lg-6 col-md-6 form-group">
                                        <input type="text" name="first_name" class="form--control" placeholder="{{ __("First Name") }}" required>
                                    </div>
                                    <div class="col-lg-6 col-md-6 form-group">
                                        <input type="text" name="last_name" class="form--control" placeholder="{{ __("Last Name") }}" required>
                                    </div>
                                    <div class="col-lg-12 form-group">
                                        <input type="email" name="email" class="form--control" placeholder="{{ __("Your Email") }}" required>
                                    </div>
                                    
                                    <div class="col-lg-12 form-group">
                                        <textarea class="form--control" name="message" placeholder="{{ __("Your Message") }}"></textarea>
                                    </div>
                                    <x-security.google-recaptcha-field />
                                    <div class="col-lg-12 form-group">
                                        <button type="submit" class="btn--base mt-20">{{ __("Send Message") }} <i class="las la-angle-right"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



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

           $(document).on('submit', '.contact-form', function(e){
                e.preventDefault();
                $.ajax({
                    type: "POST",
                    url: "{{ setRoute('contact.store') }}",
                    data: new FormData(this),
                    dataType: "json",
                    contentType: false,
                    processData: false,
                    cache: false,
                    success: function (data) {
                        $('.contact-form')[0].reset();
                        throwMessage('success',data.message.success);
                    },
                    error: function(xhr, ajaxOption, thrownError){
                        var errorObj = JSON.parse(xhr.responseText);
                        console.log(errorObj.message.error);
                        throwMessage('error',errorObj.message.error);
                    },
                });
            });

    </script>

@endpush
