@extends('layouts.master')
@php
    $defualt_lang = get_default_language_code()??'en';
    $register_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::REGISTER_SECTION);
    $register = App\Models\Admin\SiteSections::getData($register_slug)->first();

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
                            <img src="{{ get_image(@$register->value->user_image,'site-section') }}" alt="element">
                        </div>
                        <div class="account-form-area">
                            <div class="account-logo text-center">
                                <a class="site-logo site-title" href="{{ setRoute('index') }}">
                                    <img src="{{ get_logo($basic_settings) }}"  data-white_img="{{ get_logo($basic_settings,'white') }}"
                                    data-dark_img="{{ get_logo($basic_settings,'dark') }}"
                                        alt="site-logo">
                                </a>
                            </div>
                            <h3 class="title">{{ @$register->value->language->$defualt_lang->user_heading }}</h3>
                            <p>{{ @$register->value->language->$defualt_lang->user_sub_heading }}</p>

                            <form action="{{ setRoute('user.register.submit') }}" class="account-form" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-6 form-group">
                                        <label> {{ __("First Name") }} <span class="text--base">*</span></label>
                                        @include('admin.components.form.input',[
                                            'name'          => "firstname",
                                            'placeholder'   => __("First Name"),
                                            'value'         => old("firstname"),
                                            'required'      => 'required',
                                        ])
                                    </div>
                                    <div class="col-lg-6 form-group">
                                        <label>{{ __("Last Name") }} <span class="text--base">*</span></label>
                                        @include('admin.components.form.input',[
                                            'name'          => "lastname",
                                            'placeholder'   => __("Last Name"),
                                            'value'         => old("lastname"),
                                            'required'      => 'required',
                                        ])
                                    </div>
                                    <div class="col-lg-12 form-group">
                                        <label>{{ __("Email") }} <span class="text--base">*</span></label>
                                        @include('admin.components.form.input',[
                                            'type'          => "email",
                                            'name'          => "email",
                                            'placeholder'   => __("Email"),
                                            'value'         => old("email"),
                                            'required'      => 'required',
                                        ])
                                    </div>
                                    <div class="col-lg-12 form-group show_hide_password">
                                        <label>{{ __("Password") }} <span class="text--base">*</span></label>
                                        <input type="password" class="form--control" name="password" placeholder="{{ __("Password") }}" required>
                                        <a href="javascript:void(0)" class="show-pass"><i class="fa fa-eye-slash" aria-hidden="true"></i></a>

                                    </div>
                                    <?php
                                        $agree_policy = DB::table('basic_settings')->first();
                                    ?>
                                    @if ($agree_policy->agree_policy == true)
                                        <div class="col-lg-12 form-group">
                                            <div class="custom-check-group">
                                                <input type="checkbox" id="level-1" name="agree">
                                                <label for="level-1" class="mb-0">{{ __("I have read agreed with the") }} <a href="{{ url('useful-link/terms-condition') }}" class="text--base">{{ __("Terms & Conditions") }}</a></label>
                                            </div>

                                        </div>
                                    @endif
                                    <x-security.google-recaptcha-field />
                                    <div class="col-lg-12 form-group text-center">
                                        <button type="submit" class="btn--base w-100">{{ __("Register Now") }}</button>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="account-item text-center mt-10">
                                            <label>{{ __("Already Have An Account?") }} <a href="{{ setRoute('user.login') }}" class="text--base">{{ __("Login Now") }}</a></label>
                                        </div>
                                    </div>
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

@push('script')
    <script>
        getAllCountries("{{ setRoute('global.countries') }}",$(".country-select"));
        $(document).ready(function(){
            $("select[name=country]").change(function(){
                var phoneCode = $("select[name=country] :selected").attr("data-mobile-code");
                placePhoneCode(phoneCode);
            });

            setTimeout(() => {
                var phoneCodeOnload = $("select[name=country] :selected").attr("data-mobile-code");
                placePhoneCode(phoneCodeOnload);
            }, 400);
        });

    </script>

@endpush
