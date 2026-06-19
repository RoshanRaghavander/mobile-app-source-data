@php
    $banner_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::BANNER_SECTION);
    $homeBanner = App\Models\Admin\SiteSections::getData($banner_slug)->first();
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp


<div class="category-section pt-60">
    <div class="container">
        <div class="category-area">
            <div class="row justify-content-center ml-b-20">
                <div class="col-lg-12">
                    <div class="category-slider">
                        <div class="swiper-wrapper">
                            @forelse ($categories as $category)
                                <div class="swiper-slide">
                                    <a href="{{ route('category.services',$category->id) }}" class="category-item text-center">
                                        <div class="category-icon">
                                            <img src="{{ get_image(@$category->image,'category') }}" alt="">
                                        </div>
                                        <div class="category-content">
                                            <h5 class="title">{{ $category->name }}</h5>
                                        </div>
                                    </a>
                                </div>
                                @empty
                                    <span class="text-center mx-auto my-3"> {{ __("Categories Not Found") }} </span>
                            @endforelse

                        </div>
                        <div class="ruddra-next">
                            <i class="fas fa-angle-right"></i>
                        </div>
                        <div class="ruddra-prev">
                            <i class="fas fa-angle-left"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
