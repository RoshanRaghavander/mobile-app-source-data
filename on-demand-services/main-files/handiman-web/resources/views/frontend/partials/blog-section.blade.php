
@php
    $section_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::BLOG_SECTION);
    $blogs = App\Models\Admin\SiteSections::getData($section_slug)->first();
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp
<section class="blog-section ptb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 text-center">
                <div class="section-header">
                    <span class="section-sub-title"><i class="fas fa-broom"></i> {{ strtoupper(@$blogs->value->language->$default->title ?? $blogs->value->language->$default_lang->title) }}</span>
                    <h2 class="section-title">{{ @$blogs->value->language->$default->heading ?? $blogs->value->language->$default_lang->heading }}</h2>
                    <p>{{ @$blogs->value->language->$default->sub_heading ?? $blogs->value->language->$default_lang->sub_heading  }}</p>
                </div>
            </div>
        </div>
        <div class="row mb-30-none justify-content-center">
            @forelse ($home_blogs as $item)
                <div class="col-xl-4 col-lg-4 col-md-6 mb-30">
                    <div class="blog-item">
                        <div class="blog-item-thumb">
                            <a href="{{ route('blog.details',[$item->id,$item->slug]) }}"><img src="{{ get_image(@$item->image,'blog') }}" alt="blog"> </a>
                        </div>
                        <div class="blog-item-content">
                            <div class="blog-item-top-content">
                                <div class="title-area">
                                    <p>{{ @$item->category->name }}</p>
                                </div>
                            </div>
                            <h4 class="title"><a href="{{ route('blog.details',[$item->id,$item->slug]) }}">{{ @$item->name->language->$default->name ?? @$item->name->language->$default_lang->name }}</a></h4>
                            <div class="blog-item-bottom-content">
                                <div class="thumb-area">
                                    <div class="thumb-title">
                                        <h5 class="thumb-title-text">{{ @$item->admin->fullName }}</h5>
                                        <span>{{ dateFormat('d F, Y', @$item->created_at) }}</span>
                                    </div>
                                </div>
                                <div class="blog-item-btn-area">
                                    <a href="{{ route('blog.details',[$item->id,$item->slug]) }}">{{ __("Read More") }} <i class="las la-angle-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <span class="text-center mb-60">{{ __("Blogs Not Found") }}</span>
            @endforelse


        </div>
        <div class="blog-item-btn-area text-center mt-30">
            <a href="{{ route('blog') }}" class="btn--base"><i class="las la-shopping-bag"></i> {{ __("View More") }} </a>
        </div>
    </div>
</section>
