@extends('frontend.layouts.master')
@php
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp

@push("css")

@endpush

@section('content')

<div class="empty-gap pt-120"></div>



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



<div class="pb-120"></div>





@endsection


@push("script")

@endpush
