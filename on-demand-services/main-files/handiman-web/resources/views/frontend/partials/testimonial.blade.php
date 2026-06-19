@php
    $section_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::TESTIMONIALS_SECTION);
    $testimonials = App\Models\Admin\SiteSections::getData($section_slug)->first();
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp

<section class="testimonial-section pt-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 text-center">
                <div class="section-header">
                    <span class="section-sub-title"><i class="fas fa-broom"></i> {{ strtoupper(@$testimonials->value->language->$default->title ?? @$testimonials->value->language->$default_lang->title) }}</span>
                    <h2 class="section-title">{{ @$testimonials->value->language->$default->heading ?? @$testimonials->value->language->$default_lang->heading }}</h2>
                    <p>{{ @$testimonials->value->language->$default->sub_heading ?? @$testimonials->value->language->$default_lang->sub_heading }}</p>
                </div>
            </div>
        </div>
        <div class="testimonial-slider-wrapper">
            <div class="testimonial-slider">
                <div class="swiper-wrapper">
                    @forelse (@$testimonials->value->items ?? [] as $key => $item)
                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <div class="testimonial-user-area">
                                    <div class="user-area">
                                        <img src="{{ get_image(@$item->image,'site-section') }}" alt="user">
                                    </div>
                                    <div class="title-area">
                                        <h5>{{ @$item->language->$default->name ?? $item->language->$default_lang->name }}</h5>
                                        <p>&lt; {{ @$item->language->$default->testimonials_title ?? @$item->language->$default_lang->testimonials_title}} &gt;</p>
                                    </div>
                                </div>
                                <p class="pt-20"> {{ @$item->language->$default->details ?? @$item->language->$default_lang->details }}</p>
                                <div class="testimonial-bottom-wrapper">
                                    <ul class="testimonial-icon-list">
                                        @for ($i = 0; $i < 5; $i++)
                                            @if (@$item->language->$default->star ?? @$item->language->$default_lang->star - $i >= 1)
                                                {{-- Full Star --}}
                                                <li><i class="las la-star"></i></li>
                                            @elseif (@$item->language->$default->star ?? @$item->language->$default_lang->star - $i > 0)
                                                {{-- Half Star --}}
                                                <li><i class="las la-star-half-alt"></i></li>
                                            @else {{-- Empty Star --}}
                                                <li><i class="las la-star-o"></i></li>
                                            @endif
                                        @endfor
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @empty
                        <span class="text-center mx-auto my-3"> {{ __("Testimonials Not Found") }} </span>
                    @endforelse
                </div>
                    <div class="slider-nav-area">
                        <div class="slider-prev slider-nav">
                            <i class="las la-angle-left"></i>
                        </div>
                        <div class="slider-next slider-nav">
                            <i class="las la-angle-right"></i>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</section>
