@extends('frontend.layouts.master')
@php
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp

@section('content')

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start privacy-policy
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<section class="privacy-policy-section ptb-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="privacy-policy-wrapper">
                    <h2>{{ @$page->title->language->$default->title ?? $page->title->language->$default_lang->title }} </h2>

                    @php
                        echo $page->details->language->$default->details ?? $page->details->language->$default_lang->details
                    @endphp

                </div>
            </div>
        </div>
    </div>
</section>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End privacy-policy
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

@endsection


@push("script")

@endpush
