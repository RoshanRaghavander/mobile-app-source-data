@php
    $banner_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::BANNER_SECTION);
    $banner_section = App\Models\Admin\SiteSections::getData($banner_slug)->first();
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp


<section class="banner-section bg-overlay-black-two bg_img" data-background="{{ get_image(@$banner_section->value->image,'site-section') }}">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-9 text-center">
                <div class="banner-content">
                    <h2 class="title">{{ @$banner_section->value->language->$default->heading ?? $banner_section->value->language->$default_lang->heading }}</h2>
                    <h3 class="sub-title">{{ @$banner_section->value->language->$default->sub_heading ?? $banner_section->value->language->$default_lang->sub_heading }}</h3>
                    <form action="{{ route('search') }}" method="GET" class="banner-form">
                        <div class="row">
                            <div class="col-lg-3 form-group form-group--style">
                                <label class="banner-icon--style"><i class="fas fa-globe-americas"></i></label>
                                <div class="location-select">
                                    <select class="chosen-select locations" id="state" name="state">
                                        <option value="">{{ __("Choose State") }}</option>
                                        @foreach ($state as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 form-group form-group--style">
                                <label class="banner-icon--style"><i class="fas fa-map-marked-alt"></i></label>
                                <div class="location-select">
                                    <select class="chosen-select locations" id="city" name="city">
                                        <option value="">{{ __("Choose City") }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6 form-group">
                                <label class="banner-icon"><button type="submit"> <i class="fas fa-search"></i> </button></label>
                                <input type="text" name="search" placeholder="{{ __("Find your service here e.g. Ac,Car,Facial...") }}">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
