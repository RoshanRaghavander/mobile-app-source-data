@extends('frontend.layouts.master')

@php
    $default = selectedLang();
    $default_lang = system_default_lang();

@endphp

@section('content')
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Blog
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<section class="blog-section ptb-120">
    <div class="container">
        <div class="row mb-30">
            <div class="col-xl-8 col-lg-7 col-md-12 mb-30">
                <div class="row justify-content-center mb-30-none">
                    <div class="col-xl-12 mb-30">
                        <div class="blog-item-details">
                            <div class="blog-thumb">
                                <img src="{{ get_image($blog->image, 'blog') }}" alt="blog">
                            </div>
                            <div class="blog-content">
                                <h3 class="title">{{ @$blog->name->language->$default->name ?? $blog->name->language->$default_lang->name }}</h3>
                                <p>{!! @$blog->details->language->$default->details ?? $blog->details->language->$default_lang->details  !!}</p>
                                <div class="blog-tag-wrapper">
                                    <span>{{ __("Tags:") }}</span>
                                    <ul class="blog-footer-tag">
                                        @foreach($blog->tags as $tag)
                                            <li> <a href="#"> {{ $tag }} </a> </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('frontend.partials.blog-aside', compact('categories','blogs','blog','recentPost'))

        </div>
    </div>
</section>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Blog
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
@endsection

@push("script")

@endpush
