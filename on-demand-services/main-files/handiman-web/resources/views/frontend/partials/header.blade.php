@php
    $contact_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::CONTACT_SECTION);
    $contact = App\Models\Admin\SiteSections::getData($contact_slug)->first();

    $footer_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::FOOTER_SECTION);
    $footer = App\Models\Admin\SiteSections::getData($footer_slug)->first();
    $current_url = URL::current();
    $default = selectedLang();
    $default_lang = system_default_lang();

@endphp
<header class="header-section">
    <div class="header">
        <div class="header-top-area">
            <div class="container">
                <div class="header-top-wrapper">
                    <h6 class="title"><i class="fas fa-clock"></i> {{ @$contact->value->language->$default->title ?? $contact->value->language->$default_lang->title }}</h6>
                    <a href="{{ route('contact') }}" class="btn--base">{{ __("CONTACT US") }}</a>
                </div>
            </div>
        </div>
        <div class="header-middle-area">
            <div class="container">
                <div class="header-middle-wrapper">

                    <a class="site-logo site-title" href="{{ setRoute('index') }}">
                        <img src="{{ get_logo($basic_settings) }}"  data-white_img="{{ get_logo($basic_settings,'white') }}"
                        data-dark_img="{{ get_logo($basic_settings,'dark') }}"
                            alt="site-logo">
                    </a>

                    <div class="header-middle-content">
                        <div class="header-address-area">
                            <div class="header-address-item">
                                <div class="thumb">
                                    <img src="{{ get_image('frontend/images/icon/location.gif') }}" alt="l">
                                </div>
                                <div class="content">
                                    <span>{{ __("OFFICE ADDRESS") }}</span>
                                    <h6 class="title">{{ @$contact->value->language->$default->address ?? $contact->value->language->$default_lang->address }}
                                    </h6>
                                </div>
                            </div>
                            <div class="header-address-item">
                                <div class="thumb">
                                    <img src="{{ get_image('frontend/images/icon/email.gif') }}" alt="l">
                                </div>
                                <div class="content">
                                    <span>{{ __("CONTACT MAIL") }}</span>
                                    <h6 class="title">{{ @$contact->value->language->$default->email ?? $contact->value->language->$default_lang->email  }}</h6>
                                </div>
                            </div>
                        </div>
                        <ul class="header-social-list">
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
        <div class="header-bottom-area">
            <div class="container">
                <div class="header-menu-content">
                    <nav class="navbar navbar-expand-lg p-0">
                        <a class="site-logo site-title" href="{{ setRoute('index') }}">
                            <img src="{{ get_logo($basic_settings) }}"  data-white_img="{{ get_logo($basic_settings,'white') }}"
                            data-dark_img="{{ get_logo($basic_settings,'dark') }}"
                                alt="site-logo">
                        </a>
                        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="fas fa-bars"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav main-menu me-auto">
                                <?php
                                    $pages = DB::table('setup_pages')->where('status',1)->get();
                                ?>
                                @foreach ($pages as $item)
                                <li><a href="{{ url($item->url) }}" class="nav-link @if ($current_url == url($item->url)) active @endif">{{ __($item->title) }}</a></li>
                                @endforeach

                                @if (Auth::guard('web')->check())
                                <li><a href="{{ setRoute('user.dashboard') }}" class="nav-link">{{ __("Dashboard") }}</a></li>
                                @else
                                <li><a href="{{ setRoute('user.login') }}" class="nav-link">{{ __("Login") }}</a></li>
                                @endif

                            </ul>
                            <div class="header-action">
                                <a href="#0" class="btn--base" data-bs-toggle="modal" data-bs-target=".bd-example-modal-app"><i class="lab la-google-play me-2"></i>{{ __("Download App") }}</a>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
