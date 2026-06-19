
@extends('layouts.master')
@php
    $defualt_lang = get_default_language_code()??'en';
    $login_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::LOGIN_SECTION);
    $login = App\Models\Admin\SiteSections::getData($login_slug)->first();
@endphp

@push('css')

@endpush

@section('content')
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Account
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <section class="account-section">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-10 col-md-12">
                    <div class="account-wrapper">
                        <div class="account-thumb">
                            <img src="{{ get_image(@$login->value->user_image,'site-section') }}" alt="element">
                        </div>
                        <div class="account-form-area">
                            <div class="account-logo text-center">
                                <a class="site-logo site-title" href="{{ setRoute('index') }}">
                                    <img src="{{ get_logo($basic_settings) }}"  data-white_img="{{ get_logo($basic_settings,'white') }}"
                                    data-dark_img="{{ get_logo($basic_settings,'dark') }}"
                                        alt="site-logo">
                                </a>
                            </div>
                            <h3 class="title">{{ @$login->value->language->$defualt_lang->user_heading }}</h3>
                            <p>{{ @$login->value->language->$defualt_lang->user_sub_heading }}</p>

                            <form action="{{ setRoute('user.login.submit') }}" class="account-form" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-12 form-group">
                                        <label> {{ __("Username OR Email Address") }} <span class="text--base">*</span></label>
                                        @include('admin.components.form.input',[
                                            'name'          => "credentials",
                                            'placeholder'   => __("Username OR Email Address"),
                                            'required'      => true,
                                        ])
                                    </div>

                                    <div class="col-lg-12 form-group show_hide_password">
                                        <label>{{ __("Password") }} <span class="text--base">*</span></label>
                                        <input type="password" class="form-control form--control" name="password" placeholder="{{ __("Enter Password") }}" required>
                                        <a href="javascript:void(0)" class="show-pass"><i class="fa fa-eye-slash" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="col-lg-12 form-group">
                                        <div class="forgot-item">
                                            <label><a href="{{ setRoute('user.password.forgot') }}" class="text--base">{{ __("Forgot Password?") }}</a></label>
                                        </div>
                                    </div>
                                    <x-security.google-recaptcha-field />
                                    <div class="col-lg-12 form-group text-center">
                                        <button type="submit" class="btn--base w-100">{{ __("Login Now") }}</button>
                                    </div>
                                    <div class="or-area">
                                        <span class="or-line"></span>
                                        <span class="or-title">{{ __("or") }}</span>
                                        <span class="or-line"></span>
                                    </div>

                                    @php
                                        $user_registration_switch = DB::table('basic_settings')->first();
                                    @endphp

                                    @if ($user_registration_switch->user_registration == true)
                                        <div class="col-lg-12">
                                            <div class="account-item text-center mt-10">
                                                <label>{{ __("Don't Have An Account?") }} <a href="{{ setRoute('user.register') }}" class="text--base">{{ __("Register Now") }}</a></label>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Account
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->



<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start bubbles
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<ul class="bg-bubbles">
    <li></li>
    <li></li>
    <li></li>
    <li></li>
    <li></li>
    <li></li>
    <li></li>
    <li></li>
    <li></li>
    <li></li>
</ul>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End bubbles
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


@endsection
