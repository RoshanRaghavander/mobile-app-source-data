
@php
    $section_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::FAQ_SECTION);
    $faq = App\Models\Admin\SiteSections::getData($section_slug)->first();
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Faq
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<section class="faq-section pt-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 text-center">
                <div class="section-header">
                    <span class="section-sub-title"><i class="fas fa-broom"></i> {{ strtoupper(@$faq->value->language->$default->title ?? $faq->value->language->$default_lang->title) }} </span>
                    <h2 class="section-title"> {{ @$faq->value->language->$default->heading ?? $faq->value->language->$default_lang->heading }}</h2>
                    <p>{{ @$faq->value->language->$default->sub_heading ?? $faq->value->language->$default_lang->sub_heading }}</p>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-6">
                <div class="faq-wrapper">
                    @if(isset($faq->value->items))
                        @php
                            $count = 1;
                        @endphp
                        @foreach($faq->value->items ?? [] as $key => $item)
                            <div class="faq-item">
                                <h3 class="faq-title"><span class="title">{{ @$item->language->$default->question ?? $item->language->$default_lang->question }}</span><span
                                        class="right-icon"></span></h3>
                                <div class="faq-content">
                                    <p>{{ @$item->language->$default->answer ?? $item->language->$default_lang->answer}}</p>
                                </div>
                            </div>
                        @php
                            $count++;
                        @endphp
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

    </div>
</section>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Faq
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
