@if (admin_permission_by_name("admin.service.schedule.time.store"))
    <div id="time-add" class="mfp-hide large">
        <div class="modal-data">
            <div class="modal-header px-0">
                <h5 class="modal-title">{{ __("Add New") }}</h5>
            </div>
            <div class="modal-form-data">
                <form class="modal-form" method="POST" action="{{ route('admin.service.schedule.time.store') }}">
                    @csrf
                    <div class="row mb-10-none">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 form-group">
                                @include('admin.components.form.input',[
                                    'label'         => __("Start Time")."*",
                                    'name'          => "start_time",
                                    'value'         => old("time"),
                                    'type'         => "time",
                                ])
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 form-group">
                                @include('admin.components.form.input',[
                                    'label'         => __("End Time")."*",
                                    'name'          => "end_time",
                                    'value'         => old("time"),
                                    'type'         => "time",
                                ])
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
            openModalWhenError("time-add","#time-add");

        </script>
    @endpush
@endif
