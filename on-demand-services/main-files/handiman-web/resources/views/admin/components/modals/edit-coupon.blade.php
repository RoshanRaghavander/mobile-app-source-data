@if (admin_permission_by_name("admin.coupon.update"))
    <div id="edit_coupon" class="mfp-hide large">
        <div class="modal-data">
            <div class="modal-header px-0">
                <h5 class="modal-title">{{ __("Edit Coupon") }}</h5>
            </div>
            <div class="modal-form-data">
                <form class="modal-form" method="POST" action="{{ setRoute('admin.coupon.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method("PUT")
                    <input type="hidden" name="target" value="{{ old("target") }}">
                    <div class="row mb-10-none">
                        <div class="col-xl-6 col-lg-6 form-group mt-2">
                            @include('admin.components.form.input',[
                                'label'         => __("Code")."*",
                                'name'          => "code",
                                'value'         => old("code"),
                            ])
                        </div>
                        <div class="col-xl-6 col-lg-6 form-group mt-2">
                            @include('admin.components.form.input',[
                                'label'         => __("Amount")."*",
                                'name'          => "amount",
                                'type'          => "number",
                                'value'         => old("amount"),
                            ])
                        </div>

                        <div class="col-xl-6 col-lg-6 form-group mt-2">
                            @include('admin.components.form.input',[
                                'label'         => __("Count"),
                                'name'          => "coupon_count",
                                'value'         => old("coupon_count"),
                            ])
                        </div>
                        <div class="col-xl-6 col-lg-6 form-group mt-2">
                            @include('admin.components.form.input',[
                                'label'         => __("Expiration Date"),
                                'name'          => "valid_date",
                                'type'          => "date",
                                'value'         => old("valid_date"),
                            ])
                        </div>

                        <div class="col-xl-12 col-lg-12 form-group mt-2">
                            <label for="expiration_type">{{ __("Expiration Type") }}*</label>
                            <select name="expiration_type" id="expiration_type" class="form--control">
                                <option value="1">{{ __("Number") }}</option>
                                <option value="2">{{ __("Date") }}</option>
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
            openModalWhenError("edit_coupon","#edit_coupon");

            $(".edit-modal-button").click(function(){
                var oldData = JSON.parse($(this).parents("tr").attr("data-item"));

                var editModal = $("#edit_coupon");

                editModal.find("form").first().find("input[name=target]").val(oldData.id);
                editModal.find("input[name=code]").val(oldData.code);
                editModal.find("input[name=coupon_count]").val(oldData.coupon_count);
                editModal.find("input[name=amount]").val(oldData.amount);
                editModal.find("input[name=valid_date]").val(oldData.valid_date);
                editModal.find("select[name=expiration_type]").val(oldData.expiration_type);


                openModalBySelector("#edit_coupon");
            });
        </script>
    @endpush
@endif
