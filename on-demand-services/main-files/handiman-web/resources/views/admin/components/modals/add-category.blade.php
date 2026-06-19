@if (admin_permission_by_name("admin.category.store"))
    <div id="role-add" class="mfp-hide large">
        <div class="modal-data">
            <div class="modal-header px-0">
                <h5 class="modal-title">{{ __("Add New Category") }}</h5>
            </div>
            <div class="modal-form-data">
                <form class="modal-form" method="POST" action="{{ setRoute('admin.category.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-10-none">
                        <div class="col-xl-12 col-lg-12 form-group mt-2">
                            @include('admin.components.form.input',[
                                'label'         => __("Name")."*",
                                'name'          => "name",
                                'value'         => old("name"),
                            ])
                        </div>
                        <div class="col-xl-12 col-lg-12 form-group">
                            @include('admin.components.form.input-file',[
                                'label'             => __("Icon Image")."*",
                                'name'              => "image",
                                'class'             => "file-holder",
                                'old_files_path'    => files_asset_path("site-section"),
                                'old_files'         => $data->value->items->image ?? "",
                            ])
                        </div>

                        <div class="col-xl-12 col-lg-12 form-group mt-2">
                            <div class="row mb-2">
                                <div class="col-md-12">
                                    <label for=""> {{ __("Select State") }} *</label>
                                    <div class="custom-check-group">
                                        <input type="checkbox" name="checkbox" id="check-all-button" required>
                                        <label class="input-span text--danger" for="check-all-button">{{ __("Select All") }} </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                @foreach ($state as $item)
                                    <div class="col-md-4">
                                        <div class="custom-check-group">
                                            <input type="checkbox" name="state_id[]" id="{{ $item->name }}" value="{{ $item->id }}">
                                            <label for="{{ $item->name }}">{{ $item->name }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-xl-12 col-lg-12 form-group d-flex align-items-center justify-content-between mt-4">
                            <button type="button" class="btn btn--danger modal-close">{{ __("Cancel") }}</button>
                            <button type="submit" class="btn btn--base">{{ __("Add") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('script')
        <script>
            openModalWhenError("role-add","#role-add");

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
