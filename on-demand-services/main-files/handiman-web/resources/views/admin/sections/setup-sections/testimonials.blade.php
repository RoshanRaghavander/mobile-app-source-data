@php
    $default_lang_code = language_const()::NOT_REMOVABLE;
    $system_default_lang = get_default_language_code();
    $languages_for_js_use = $languages->toJson();
@endphp
@extends('admin.layouts.master')

@push('css')
<link rel="stylesheet" href="{{ asset('backend/css/fontawesome-iconpicker.css') }}">
    <style>
        .fileholder {
            min-height: 374px !important;
        }

        .fileholder-files-view-wrp.accept-single-file .fileholder-single-file-view,.fileholder-files-view-wrp.fileholder-perview-single .fileholder-single-file-view{
            height: 330px !important;
        }
    </style>
@endpush

@section('page-title')
    @include('admin.components.page-title',['title' => __($page_title)])
@endsection

@section('breadcrumb')
    @include('admin.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("admin.dashboard"),
        ]
    ], 'active' => __("Setup Section")])
@endsection

@section('content')
    <div class="custom-card">
        <div class="card-header">
            <h6 class="title">{{ __($page_title) }}</h6>
        </div>

        <div class="card-body">
            <form class="card-form" action="{{ setRoute('admin.setup.sections.section.update',$slug) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row justify-content-center mb-10-none">
                    <div class="col-xl-12 col-lg-12">
                        <div class="product-tab">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <button class="nav-link @if (get_default_language_code() == language_const()::NOT_REMOVABLE) active @endif" id="english-tab" data-bs-toggle="tab" data-bs-target="#english" type="button" role="tab" aria-controls="english" aria-selected="false">English</button>
                                    @foreach ($languages as $item)
                                        <button class="nav-link @if (get_default_language_code() == $item->code) active @endif" id="{{$item->name}}-tab" data-bs-toggle="tab" data-bs-target="#{{$item->name}}" type="button" role="tab" aria-controls="{{ $item->name }}" aria-selected="true">{{ $item->name }}</button>
                                    @endforeach

                                </div>
                            </nav>
                            <div class="tab-content" id="nav-tabContent">
                                <div class="tab-pane @if (get_default_language_code() == language_const()::NOT_REMOVABLE) fade show active @endif" id="english" role="tabpanel" aria-labelledby="english-tab">
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-6">
                                            <div class="form-group">
                                                @include('admin.components.form.input',[
                                                    'label'     => __("Title")."*",
                                                    'name'      => $default_lang_code . "_title",
                                                    'value'     => old($default_lang_code . "_title",$data->value->language->$default_lang_code->title ?? "")
                                                ])
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6">
                                            <div class="form-group">
                                                @include('admin.components.form.input',[
                                                    'label'     => __("Heading")."*",
                                                    'name'      => $default_lang_code . "_heading",
                                                    'value'     => old($default_lang_code . "_heading",$data->value->language->$default_lang_code->heading ?? "")
                                                ])
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        @include('admin.components.form.textarea',[
                                            'label'     => __("Sub Heading")."*",
                                            'name'      => $default_lang_code . "_sub_heading",
                                            'value'     => old($default_lang_code . "_sub_heading",$data->value->language->$default_lang_code->sub_heading ?? ""),
                                            'data_limit' => 1000,
                                        ])
                                    </div>
                                </div>

                                @foreach ($languages as $item)
                                    @php
                                        $lang_code = $item->code;
                                    @endphp
                                <div class="tab-pane @if (get_default_language_code() == $item->code) fade show active @endif" id="{{ $item->name }}" role="tabpanel" aria-labelledby="english-tab">
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-6">
                                            <div class="form-group">
                                                @include('admin.components.form.input',[
                                                    'label'     => __("Title")."*",
                                                    'name'      => $lang_code . "_title",
                                                    'value'     => old($lang_code . "_title",$data->value->language->$lang_code->title ?? "")
                                                ])
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6">
                                            <div class="form-group">
                                                @include('admin.components.form.input',[
                                                    'label'     => __("Heading")."*",
                                                    'name'      => $lang_code . "_heading",
                                                    'value'     => old($lang_code . "_heading",$data->value->language->$lang_code->heading ?? "")
                                                ])
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        @include('admin.components.form.textarea',[
                                            'label'     => __("Sub Heading"),
                                            'name'      => $lang_code . "_sub_heading",
                                            'value'     => old($lang_code . "_sub_heading",$data->value->language->$lang_code->sub_heading ?? ""),
                                            'data_limit' => 1000,
                                        ])
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>


                    <div class="col-xl-12 col-lg-12 form-group">
                        @include('admin.components.button.form-btn',[
                            'class'         => "w-100 btn-loading",
                            'text'          => __("Submit"),
                            'permission'    => "admin.setup.sections.section.update"
                        ])
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="table-area">
        <div class="table-wrapper">
            <div class="table-header">
                <h5 class="title">{{ __("Setup Testimonial Items") }}</h5>
                <div class="table-btn-area">
                    @include('admin.components.link.add-default',[
                        'text'          => __("Add Item"),
                        'href'          => "#add-item",
                        'class'         => "modal-btn",
                        'permission'    => "admin.setup-sections.section.item.store",
                    ])
                </div>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __("Image") }}</th>
                            <th>{{ __("Name") }}</th>
                            <th>{{ __("Title") }}</th>
                            <th>{{ __("Details") }}</th>
                            <th>{{ __("Star") }}</th>
                            <th>{{ __("Action") }}</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse (@$data->value->items ?? [] as $key => $item)


                            <tr data-item="{{ json_encode($item) }}">
                                <td><img height="50" width="50" src="{{ get_image($item->image ?? '','site-section') }}" alt=""></td>
                                <td>{{ @$item->language->$system_default_lang->name ?? "" }}</td>
                                <td>{{ @$item->language->$system_default_lang->testimonials_title ?? "" }}</td>
                                <td>{{ @$item->language->$system_default_lang->details ?? "" }}</td>
                                <td>{{ @$item->language->$system_default_lang->star ?? "" }}</td>
                                <td>
                                    <button class="btn btn--base edit-modal-button"><i class="las la-pencil-alt"></i></button>
                                    <button class="btn btn--base btn--danger delete-modal-button" ><i class="las la-trash-alt"></i></button>
                                </td>
                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 6])
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="faq-veiw-modal" class="mfp-hide">
        <div class="modal-data">
            <div class="modal-header px-0">
                <h5 class="modal-title">{{ __("View Faq") }}</h5>
            </div>
            <div class="modal-form-data">
                <p class="view"></p>
            </div>
        </div>
    </div>


{{-- faq Edit Modal --}}
@include('admin.components.modals.edit-testimonials')

{{-- faq Add Modal --}}
@include('admin.components.modals.add-testimonials')



@endsection

@push('script')
    <script src="{{ asset('backend/js/fontawesome-iconpicker.js') }}"></script>
    <script>
        $('.icp-auto').iconpicker();
        openModalWhenError("add-item","#add-item");
        openModalWhenError("edit-item","#edit-item");

        var default_language = "{{ $default_lang_code }}";
        var system_default_language = "{{ $system_default_lang }}";
        var languages = "{{ $languages_for_js_use }}";
        languages = JSON.parse(languages.replace(/&quot;/g,'"'));

        $(".edit-modal-button").click(function(){
            var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
            var editModal = $("#edit-item");



            editModal.find("form").first().find("input[name=target]").val(oldData.id);
            editModal.find("input[name="+default_language+"_name_edit]").val(oldData.language[default_language].name);
            editModal.find("input[name="+default_language+"_testimonials_title_edit]").val(oldData.language[default_language].testimonials_title);
            editModal.find("textarea[name="+default_language+"_details_edit]").val(oldData.language[default_language].details);
            editModal.find("input[name="+default_language+"_star_edit]").val(oldData.language[default_language].star);


            $.each(languages,function(index,item) {
                // console.log(oldData.language[item.code].name);
                editModal.find("input[name="+item.code+"_name_edit]").val((oldData.language[item.code] == undefined) ? '' : oldData.language[item.code].name);
                editModal.find("input[name="+item.code+"_testimonials_title_edit]").val((oldData.language[item.code] == undefined) ? '' : oldData.language[item.code].testimonials_title);
                editModal.find("textarea[name="+item.code+"_details_edit]").val((oldData.language[item.code] == undefined) ? '' : oldData.language[item.code].details);
                editModal.find("input[name="+item.code+"_star_edit]").val((oldData.language[item.code] == undefined) ? '' : oldData.language[item.code].star);
            });

            // editModal.find("input[name=star_edit]").val(oldData.star);

            editModal.find("input[name=image]").attr("data-preview-name",oldData.image);
            fileHolderPreviewReInit("#edit-item input[name=image]");
            openModalBySelector("#edit-item");

        });

        $(".delete-modal-button").click(function(){
            var oldData = JSON.parse($(this).parents("tr").attr("data-item"));

            var actionRoute =  "{{ setRoute('admin.setup.sections.section.item.delete',$slug) }}";
            var target = oldData.id;
            var remove     = '{{ __("Remove") }}'
            var message     = `{{ __("ru sure to delete item?") }}`;

            openDeleteModal(actionRoute,target,message,remove);
        });
    </script>
@endpush
