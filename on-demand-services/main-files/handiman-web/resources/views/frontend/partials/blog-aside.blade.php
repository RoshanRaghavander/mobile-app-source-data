<div class="col-xl-4 col-lg-5 col-md-12 mb-30">
    <div class="blog-sidebar">
        <div class="widget-box mb-30">
            <h4 class="widget-title">{{ __("Recent Posts") }}</h4>
            <div class="popular-widget-box">
                @foreach($recentPost as $key => $item)
                    <div class="single-popular-item d-flex flex-wrap align-items-center">
                        <div class="popular-item-thumb">
                            <a href="{{ route('blog.details',[$item->id,$item->slug]) }}"><img src="{{ get_image($item->image, 'blog') }}" alt="blog"></a>
                        </div>
                        <div class="popular-item-content">
                            <span class="date">{{ dateFormat('d F, Y', $item->created_at) }}</span>
                            <h5 class="title"><a href="{{ route('blog.details',[$item->id,$item->slug]) }}">{{ @$item->name->language->$default->name ?? $item->name->language->$default_lang->name }}</a></h5>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
        <div class="widget-box">
            <h4 class="widget-title">{{ __("Tags") }}</h4>
            <div class="tag-widget-box">
                <ul class="tag-list">

                        @isset($blog->tags)
                            @foreach ($blog->tags as $tag)
                                <li><a href="#0">{{ $tag }}</a></li>
                            @endforeach
                        @endisset

                </ul>
            </div>
        </div>
    </div>
</div>
