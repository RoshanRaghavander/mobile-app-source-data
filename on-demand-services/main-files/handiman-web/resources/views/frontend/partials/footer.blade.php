
@php
    $footer_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::FOOTER_SECTION);
    $footer = App\Models\Admin\SiteSections::getData($footer_slug)->first();

    $contact_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::CONTACT_SECTION);
    $contacts = App\Models\Admin\SiteSections::getData($contact_slug)->first();

    $useful_link = App\Models\UsefulLink::orderBy('id')->where('status',1)->get();
    $appSettings = App\Models\Admin\AppSettings::first();

    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp

<footer class="footer-section mb-20">
    <div class="container">
        <div class="footer-wrapper">
            <div class="row mb-30-none">
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6 mb-30">
                    <div class="footer-widget">
                        <div class="footer-logo">
                            <a class="site-logo site-title" href="{{ url('/') }}"><img src="{{ get_logo($basic_settings) }}" data-white_img="{{ get_logo($basic_settings,'white') }}"
                                data-dark_img="{{ get_logo($basic_settings,'dark') }}" alt="site-logo"></a>
                        </div>
                        <div class="footer-content">
                            <p> {{ @$footer->value->language->$default->about_details ?? $footer->value->language->$default_lang->about_details }} </p>
                        </div>
                        <div class="footer-content-bottom">
                            <ul class="footer-list logo">
                                <li><a href="#0"><i class="las la-phone-volume me-1"></i> {{ @$contacts->value->language->$default->phone ?? $contacts->value->language->$default_lang->phone }}</a></li>
                                <li><a href="#0"><i class="las la-envelope me-1"></i> {{ @$contacts->value->language->$default->email ?? $contacts->value->language->$default_lang->email}}</a></li>
                                <li><a href="#0"><i class="las la-map me-1"></i> {{ @$contacts->value->language->$default->address ?? $contacts->value->language->$default_lang->address }}</a></li>
                            </ul>

                            @php
                                $session_lan = session('local')??get_default_language_code();
                            @endphp
                            <div class="language-wrapper"> {{-- select2-auto-tokenize --}}
                                <select class="form--control langSel select2-basic">
                                    @foreach($__languages as $item)
                                        <option value="{{$item->code}}" @if( $session_lan == $item->code) selected  @endif>{{ __($item->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-2 col-xl-2 col-lg-2 col-md-6 col-sm-6 mb-30">
                    <div class="footer-widget">
                        <h4 class="widget-title">{{ __("Usefull Links") }}</h4>
                        <ul class="footer-list">

                            @foreach ($useful_link as $key=> $data)
                                <li><a href="{{ setRoute('useful.link',$data->slug) }}">{{ @$data->title->language->$default->title ?? $data->title->language->$default_lang->title }} </a></li>
                            @endforeach

                        </ul>
                    </div>
                </div>
                <div class="col-xxl-2 col-xl-2 col-lg-2 col-md-6 col-sm-6 mb-30">
                    <div class="footer-widget">
                        <h4 class="widget-title">{{ __("Download App") }}</h4>
                        <p>{{ __("app’s available for download") }}</p>
                        <ul class="footer-list two">
                            <li><a href="{{ $appSettings->android_url }}" class="app-img"><img src="{{ get_image('frontend/images/app/play_store.png') }}" alt="app"></a></li>
                            <li><a href="{{ $appSettings->iso_url }}" class="app-img"><img src="{{ get_image('frontend/images/app/app_store.png') }}" alt="app"></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6 mb-30">
                    <div class="footer-widget">
                        <h4 class="widget-title">{{ __("Newsletter") }}</h4>
                        <p>{{ @$footer->value->language->$default->newsltter_details }}</p>
                        <form action="{{ route('subscriber') }}" method="post">
                            @csrf
                            <ul class="footer-list two">
                                <li>
                                    <input type="text" name="name" placeholder="{{ __("Name") }}" class="form--control" required>
                                    <span class="input-icon"><i class="las la-user"></i></span>
                                </li>
                                <li>
                                    <input type="email" name="email" placeholder="{{ __("Email") }}" class="form--control" required>
                                    <span class="input-icon"><i class="las la-envelope"></i></span>
                                </li>
                                <li>
                                <x-security.google-recaptcha-field />
                                <button type="submit" id="subscribe-btn" class="btn--base sub-btn"> {{ __("Subscribe") }} <i class="las la-arrow-right ms-1"></i></button>
                                </li>
                            </ul>
                        </form>
                    </div>
                </div>
            </div>
            <div class="copyright-area">
                <div class="copyright-wrapper">
                    <p>{{ @$footer->value->language->$default->footer_text ?? $footer->value->language->$default_lang->footer_text }}</p>
                    <ul class="footer-social-list">

                        @foreach($footer->value->items ?? [] as $key => $item)
                            <li>
                                <a href="{{ @$item->language->$default->link }}"><i class="{{ @$item->language->$default->social_icon ?? $item->language->$default_lang->social_icon }}"></i></a>
                            </li>
                        @endforeach

                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End footer
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->



<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Download App Modal
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="modal fade bd-example-modal-app" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" id="mySmallModalLabel">
      <div class="modal-content">
        <div class="payment-form-modal-wrapper">
            <div class="date-select-wrapper mb-60">
                <h4 class="title"><i class="fas fa-cloud-download-alt"></i> {{ __("Download App") }}...!</h4>
            </div>
            <div class="footer-download d-flex justify-content-center">
                <div class="footer-download-btn">
                    <a href="{{ $appSettings->android_url }}"><img src="{{ get_image('frontend/images/app/play_store.png') }}" alt="app"></a>
                </div>
                <div class="footer-download-btn ms-4">
                    <a href="{{ $appSettings->iso_url }}"><img src="{{ get_image('frontend/images/app/app_store.png') }}" alt="app"></a>
                </div>
            </div>
        </div>
      </div>
    </div>
</div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Download App Modal
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
