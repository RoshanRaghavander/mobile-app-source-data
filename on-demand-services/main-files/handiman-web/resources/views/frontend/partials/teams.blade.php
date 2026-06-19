@php
    $section_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::TEAM_SECTION);
    $teams = App\Models\Admin\SiteSections::getData($section_slug)->first();
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp

<section class="team-section pt-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 text-center">

                    <div class="section-header">
                        <span class="section-sub-title"><i class="fas fa-broom"></i> {{ strtoupper(@$teams->value->language->$default->title ?? @$teams->value->language->$default_lang->title) }}</span>
                        <h2 class="section-title">{{ @$teams->value->language->$default->heading ?? @$teams->value->language->$default_lang->heading }}</h2>
                        <p>{{ @$teams->value->language->$default->sub_heading ?? @$teams->value->language->$default_lang->sub_heading }}</p>
                    </div>

            </div>
        </div>
        <div class="row justify-content-center mb-30-none">
           @forelse ($teams->value->items ?? [] as $key => $item)
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-30">
                    <div class="team-item">
                        <div class="team-thumb">
                            <img src="{{ get_image(@$item->image,'site-section') }}" alt="team">
                            <div class="team-social-area">
                                <ul class="team-social-list">
                                    @foreach (@$item->social_links as $value)
                                        <li><a href="{{ @$value->link }}"><i class="{{ @$value->icon }}"></i></a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="team-content">
                            <h3 class="title">{{ @$item->language->$default->name ?? @$item->language->$default_lang->name }}</h3>
                            <span class="sub-title">{{ @$item->language->$default->team_title ?? @$item->language->$default_lang->team_title  }}</span>
                        </div>
                    </div>
                </div>
           @empty
                <span class="text-center mx-auto my-5"> {{ __("Teams Not Found") }} </span>
           @endforelse


        </div>
    </div>
</section>
