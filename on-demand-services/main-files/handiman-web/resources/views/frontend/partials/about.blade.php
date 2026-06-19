@php
    $section_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::ABOUT_SECTION);
    $about = App\Models\Admin\SiteSections::getData($section_slug)->first();
    $default = selectedLang();
    $default_lang = system_default_lang();

    $service_providers = formatNumberInKNotationFrontend(@$about->value->service_providers);
    $order_served = formatNumberInKNotationFrontend(@$about->value->order_served);
    $happy_clients = formatNumberInKNotationFrontend(@$about->value->happy_clients);

@endphp

<section class="about-section pt-120">
    <div class="container">
        <div class="row mb-30-none align-items-center">
            <div class="col-xl-6 col-lg-6 col-md-12 mb-30">
                <div class="about-content-wrapper">
                    <div class="about-content-area">
                        <div class="section-header">
                            <span class="section-sub-title"><i class="fas fa-broom"></i> {{ @$about->value->language->$default->title ?? $about->value->language->$default_lang->title}}</span>
                            <h2 class="section-title">{{ @$about->value->language->$default->heading ?? $about->value->language->$default_lang->heading}}</h2>
                            <p>{{ @$about->value->language->$default->sub_heading ?? $about->value->language->$default_lang->sub_heading }}</p>
                        </div>
                    </div>
                    <div class="about-feature-area">
                        <ul class="feature-list">
                            @foreach (@$about->value->items ?? [] as $key => $item)
                                <li>{{ @$item->language->$default->title ?? $item->language->$default_lang->title }}</li>
                            @endforeach

                        </ul>
                    </div>
                    <div class="feature-statistics-wrapper">
                        <div class="row mb-30-none">
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 mb-30">
                                <div class="statistics-item">
                                    <div class="statistics-content">
                                        <div class="odo-area">
                                            <h3 class="odo-title odometer" data-odometer-final="{{ @$service_providers['value'] }}">0</h3>
                                            <h3 class="title">{{ @$service_providers['unit'] }}</h3>
                                        </div>
                                        <p>{{ __("Service Providers") }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 mb-30">
                                <div class="statistics-item">
                                    <div class="statistics-content">
                                        <div class="odo-area">
                                            <h3 class="odo-title odometer" data-odometer-final="{{ @$order_served['value'] }}">0</h3>
                                            <h3 class="title">{{ $order_served['unit'] }}</h3>
                                        </div>
                                        <p>{{ __("Order Served") }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 mb-30">
                                <div class="statistics-item">
                                    <div class="statistics-content">
                                        <div class="odo-area">
                                            <h3 class="odo-title odometer" data-odometer-final="{{ @$happy_clients['value'] }}">0</h3>
                                            <h3 class="title">{{ @$happy_clients['unit'] }}</h3>
                                        </div>
                                        <p>{{ __("Happy Clints") }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 col-md-12 mb-30">
                <div class="about-thumb text-md-center">
                    <img src="{{ get_image(@$about->value->image,'site-section') }}" alt="about">
                </div>
            </div>
        </div>
    </div>
</section>
