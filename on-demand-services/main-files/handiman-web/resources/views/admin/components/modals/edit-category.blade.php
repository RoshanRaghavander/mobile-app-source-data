@if (admin_permission_by_name("admin.category.update"))
    <div id="category_edit" class="mfp-hide large">
        <div class="modal-data">
            <div class="modal-header px-0">
                <h5 class="modal-title">{{ __("Edit Category") }}</h5>
            </div>
            <div class="modal-form-data">
                <form class="modal-form" method="POST" action="{{ setRoute('admin.category.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method("PUT")
                    <input type="hidden" name="target" value="{{ old("target") }}">
                    <div class="row mb-10-none">
                        <div class="col-xl-12 col-lg-12 form-group mt-2">
                            @include('admin.components.form.input',[
                                'label'         => __("Category Name")."*",
                                'name'          => "edit_name",
                                'value'         => old("edit_name"),
                            ])
                        </div>
                        <div class="col-xl-12 col-lg-12 form-group">
                            @include('admin.components.form.input-file',[
                                'label'             => __("Icon Image")."*",
                                'name'              => "image",
                                'class'             => "file-holder",
                                'old_files_path'    => files_asset_path("category"),
                                'old_files'         => old("old_image"),
                            ])
                        </div>

                        <div class="col-xl-12 col-lg-12 form-group mt-2" >
                            <div class="row mb-2">
                                <div class="col-md-12">
                                    <div class="custom-check-group">
                                        <input type="checkbox" name="checkbox" id="check-all-button">
                                        <label class="input-span text--danger" for="check-all-button">{{ __("Select All") }} </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                @foreach ($state as $item)
                                    <div class="col-md-4">
                                        <div class="custom-check-group">
                                            <input type="checkbox" name="state_id[]" class="category-check-box" data-name="{{ $item->name }}" id="{{ $item->name }}" value="{{ $item->id }}">
                                            <label for="{{ $item->name }}">{{ $item->name }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>


                        <label for="home"> {{ __("Show on Home") }}</label>
                        <select name="home" id="home" class="form--control select2-basic">
                            <option value="1" >{{ __("Yes") }}</option>
                            <option value="0">{{ __("No") }}</option>
                        </select>



                        <div class="col-xl-12 col-lg-12 form-group d-flex align-items-center justify-content-between mt-4">
                            <button type="button" class="btn btn--danger modal-close">{{ __("Cancel") }}</button>
                            <button type="submit" class="btn btn--base">{{ __("Update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('script')
        <script>
            openModalWhenError("category_edit","#category_edit");
            $(".edit-modal-button").click(function(){
                var oldData = JSON.parse($(this).parents("tr").attr("data-item"));

                var editModal = $("#category_edit");

                editModal.find("form").first().find("input[name=target]").val(oldData.id);
                editModal.find("input[name=edit_name]").val(oldData.name);
                editModal.find("select[name=home]").val(oldData.home).trigger('change');
                // editModal.find("input[name=icon]").val(oldData.icon);

                console.log(oldData.image);
                editModal.find("input[name=image]").attr("data-preview-name",oldData.image);
                fileHolderPreviewReInit("#category_edit input[name=image]");
                openModalBySelector("#category_edit");

                // State Checkbox Check Data
                $('.category-check-box').each(function(key , value){
                    let category_name = $(this).data('name');
                    let selector = $(this);
                    $.each(oldData.states, function (state_key, state) {
                        let state_name = state.name;
                        if(category_name == state_name){
                            selector.attr('checked', true);
                        }
                    });
                })

                openModalBySelector("#category_edit");
            });


            $(document).on('click','#check-all-button',function () {
                if (this.checked) {
                    $(':checkbox').each(function() {
                        this.checked = true;
                    })
                } else {
                    $(':checkbox').each(function() {
                        this.checked = false;
                    })
                }
            })

        </script>
    @endpush
@endif
