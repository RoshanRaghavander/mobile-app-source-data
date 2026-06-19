@extends('frontend.layouts.master')
@php
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp
@push("css")

@endpush

@section('content')




<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Blog
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

<section class="blog-section ptb-120">
    <div class="container">
        <div class="row mb-30">
            <div class="col-xl-12 col-lg-12 col-md-12 mb-30">
                <div class="row mb-30-none">
                    @forelse ($blogs as $key => $item)
                        <div class="col-xl-4 col-lg-4 col-md-6 mb-30">
                            <div class="blog-item">
                                <div class="blog-item-thumb">
                                    <a href="{{ route('blog.details',[$item->id,$item->slug]) }}"><img src="{{ get_image($item->image, 'blog') }}" alt="blog"></a>
                                </div>
                                <div class="blog-item-content">
                                    <h4 class="title"><a href="{{ route('blog.details',[$item->id,$item->slug]) }}">{{ @$item->name->language->$default->name ?? $item->name->language->$default_lang->name }}</a></h4>
                                    <div class="blog-item-bottom-content">
                                        <div class="thumb-area">
                                            <div class="thumb-title">
                                                <h5 class="thumb-title-text">{{ @$item->admin->fullName }}</h5>
                                                <span>{{ dateFormat('d F, Y', $item->created_at) }}</span>
                                            </div>
                                        </div>
                                        <div class="blog-item-btn-area">
                                            <a href="{{ route('blog.details',[$item->id,$item->slug]) }}">{{ __("Read More") }} <i class="las la-angle-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="pt-80 text-center">
                            <span>{{ __("Blogs Not Found") }}</span>
                        </div>
                    @endforelse

                </div>
                <nav>
                    {{ $blogs->links() }}
                 </nav>
            </div>

        </div>
    </div>
</section>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Blog
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


@endsection


@push("script")

@endpush
