@if (admin_permission_by_name("admin.service.schedule.time.update"))
    <div id="time_edit" class="mfp-hide large">
        <div class="modal-data">
            <div class="modal-header px-0">
                <h5 class="modal-title">{{ __("Edit Time") }}</h5>
            </div>
            <div class="modal-form-data">
                <form class="modal-form" method="POST" action="{{ route('admin.service.schedule.time.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method("PUT")
                    <input type="hidden" name="target" value="{{ old("target") }}">
                    <div class="row mb-10-none">

                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 form-group">
                            @include('admin.components.form.input',[
                                'label'         => __("Start Time")."*",
                                'name'          => "edit_start_time",
                                'value'         => old("edit_start_time"),
                                'type'         => "time",
                            ])
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 form-group">
                            @include('admin.components.form.input',[
                                'label'         => __("End Time")."*",
                                'name'          => "edit_end_time",
                                'value'         => old("edit_end_time"),
                                'type'         => "time",
                            ])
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
            openModalWhenError("time_edit","#time_edit");
            $(".edit-modal-button").click(function(){
                var oldData = JSON.parse($(this).parents("tr").attr("data-item"));

                var editModal = $("#time_edit");

                console.log(oldData);
                editModal.find("form").first().find("input[name=target]").val(oldData.id);
                editModal.find("input[name=edit_start_time]").val(oldData.start_time);
                editModal.find("input[name=edit_end_time]").val(oldData.end_time);
                editModal.find("input[name=abc]").val(oldData.start_time);

                openModalBySelector("#time_edit");
            });
        </script>
    @endpush
@endif
