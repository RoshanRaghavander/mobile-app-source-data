@if (admin_permission_by_name("admin.coupon.store"))
    <div id="coupon-add" class="mfp-hide large">
        <div class="modal-data">
            <div class="modal-header px-0">
                <h5 class="modal-title">{{ __("Add New Coupon") }}</h5>
            </div>
            <div class="modal-form-data">
                <form class="modal-form" method="POST" action="{{ setRoute('admin.coupon.store') }}" enctype="multipart/form-data">
                    @csrf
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
                            <select name="expiration_type" id="expiration_type" class="form--control select2-auto-tokenize">
                                <option value="1">{{ __("Number") }}</option>
                                <option value="2">{{ __("Date") }}</option>
                            </select>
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
            openModalWhenError("coupon-add","#coupon-add");

        </script>
    @endpush
@endif
