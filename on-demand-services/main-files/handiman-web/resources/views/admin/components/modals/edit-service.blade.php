@if (admin_permission_by_name("admin.category.update"))
    <div id="edit_service" class="mfp-hide large">
        <div class="modal-data">
            <div class="modal-header px-0">
                <h5 class="modal-title">{{ __("Edit Service") }}</h5>
            </div>
            <div class="modal-form-data">
                <form class="modal-form" method="POST" action="{{ setRoute('admin.service.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method("PUT")
                    <input type="hidden" name="target" value="{{ old("target") }}">
                    <div class="row mb-10-none">
                        <div class="col-xl-12 col-lg-12 form-group mt-2">
                            <label for="recommended"> {{ __("Recommended") }} </label>
                            <select name="recommended" id="recommended" class="form--control select2-basic">
                                <option value="1" >{{ __("Yes") }}</option>
                                <option value="0">{{ __("No") }}</option>
                            </select>
                        </div>
                        <div class="col-xl-12 col-lg-12 form-group mt-2">
                            <label for="trending"> {{ __("Trending") }} </label>
                            <select name="trending" id="trending" class="form--control select2-basic">
                                <option value="1" >{{ __("Yes") }}</option>
                                <option value="0">{{ __("No") }}</option>
                            </select>
                        </div>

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
            openModalWhenError("edit_service","#edit_service");

            $(".edit-modal-button").click(function(){
                var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
                var editModal = $("#edit_service");
                editModal.find("form").first().find("input[name=target]").val(oldData.id);
                editModal.find("select[name=recommended]").val(oldData.recommended).trigger('change');
                editModal.find("select[name=trending]").val(oldData.trending).trigger('change');

                $('.nice-select').niceSelect();

                openModalBySelector("#edit_service");
            });
        </script>
    @endpush
@endif
