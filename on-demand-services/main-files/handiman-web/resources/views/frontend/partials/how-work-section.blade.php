@php
    $banner_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::HOW_TO_WORK_SECTION);
    $how_to_work = App\Models\Admin\SiteSections::getData($banner_slug)->first();
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp



<section class="how-it-works-section pt-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8 text-center">
                <div class="section-header">
                    <span class="section-sub-title"><i class="fas fa-broom"></i>  {{ strtoupper(@$how_to_work->value->language->$default->title ?? $how_to_work->value->language->$default_lang->title) }}</span>
                    <h2 class="section-title"> {{ @$how_to_work->value->language->$default->heading ?? $how_to_work->value->language->$default_lang->heading }}</h2>
                    <p>{{ @$how_to_work->value->language->$default->sub_heading ?? $how_to_work->value->language->$default_lang->sub_heading }}</p>
                </div>
            </div>
        </div>
        <div class="how-it-works-wrapper">
            <div class="row justify-content-center mb-30-none">
                @if(isset($how_to_work->value->items))
                @php
                    $count = 0;
                @endphp
                @foreach($how_to_work->value->items ?? [] as $key => $item)
                @php
                $count += 1;
            @endphp
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-30">
                        <div class="how-it-works-item">
                            <div class="how-it-works-icon-wrapper">
                                <div class="how-it-works-icon">
                                    <i class="{{ @$item->language->$default->icon ?? $item->language->$default_lang->icon }}"></i>
                                </div>
                            </div>
                            <div class="how-it-works-content">
                                <span  class="sub-title">{{ __("Step") }} {{ $count }}</span>
                                <h4 class="title">{{ @$item->language->$default->how_to_title ?? $item->language->$default_lang->how_to_title }}</h4>
                                <p>{{ @$item->language->$default->details ?? $item->language->$default_lang->details }}</p>
                            </div>
                        </div>
                    </div>

                @endforeach
            @endif


            </div>
        </div>
    </div>
</section>
