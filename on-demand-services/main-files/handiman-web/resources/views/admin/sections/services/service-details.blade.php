@extends('admin.layouts.master')

@push('css')
@endpush

@section('page-title')
    @include('admin.components.page-title', ['title' => __($page_title)])
@endsection

@section('breadcrumb')
    @include('admin.components.breadcrumb', [
        'breadcrumbs' => [
            [
                'name' => __('Dashboard'),
                'url' => setRoute('admin.dashboard'),
            ],
        ],
        'active' => __('Service Order Details'),
    ])
@endsection

@section('content')

<div class="custom-card">
    <div class="card-header">
        <h6 class="title">{{ __("Service Order") }}</h6>
    </div>
    <div class="card-body">
        <form class="card-form">
            <div class="row align-items-center mb-10-none">
                <div class="col-xl-4 col-lg-4 form-group">
                    <ul class="user-profile-list-two">
                        <li class="two">{{__("Title")}}: <span>{{ @$data->service_name }}</span></li>
                        <li class="three">{{ __("username") }}: <span><a href="{{ setRoute('admin.users.details',@$data->vendor->username) }}">{{ @$data->vendor->username }}</a></span></li>
                        <li class="four">{{ __("Category") }}: <span>{{ @$data->category->name}} </span></li>
                        <li class="five">{{ __("Price") }}: <span>{{ number_format(@$data->price,2) }} {{ get_default_currency_code() }}  </span></li>
                    </ul>
                </div>

                <div class="col-xl-4 col-lg-4 form-group">
                    <div class="user-profile-thumb">
                        <img src="{{ get_image(@$data->thumbnail,'service') }}" alt="payment">
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 form-group">
                    <ul class="user-profile-list two">
                        <li class="one">{{__("Item")}}: <span>{{ @$data->item }} </span></li>
                        <li class="three">{{ __("State") }}: <span>{{ @$data->state->name }} </span> </li>
                        <li class="four">{{ __("City") }}: <span>{{ @$data->city->name }} </span> </li>
                        <li class="five">{{ __("Status") }}:  <span class="{{ @$data->stringStatus->class }}">{{ @$data->stringStatus->value }}</span></li>
                    </ul>
                </div>
            </div>
        </form>
        <table class="table">
            <thead>
              <tr>
                <th >{{ __("Ser Details") }}</th>
              </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{!! @$data->details !!}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<br>


@if ($data->status == 2 || @$data->status == 5)
    <div class="product-sales-btn">
        <button data-id="{{ $data->id }}" class="approve-btn w-100 btn btn--base"> {{ __("Approve") }} </button>
        <button data-id="{{ $data->id }}" class="bg--danger btn--base reject-btn w-100"> {{ __("Reject") }} </button>
    </div>
@endif




<div class="modal fade" id="approvedModal" tabindex="-1" >
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header p-3" id="approvedModalLabel">
                <h5 class="modal-title">{{ __("Approved Confirmation") }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="modal-form" action="{{ route('admin.service.approved') }}" method="POST">
                    @csrf
                    @method("PUT")
                    <div class="row mb-10-none">
                        <div class="col-xl-12 col-lg-12 form-group">
                            <input type="hidden" name="id" value="{{ @$data->id }}">
                           <p>{{ __("Are you sure to approved this request?") }}</p>
                        </div>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn--danger" data-bs-dismiss="modal">{{ __("Cancel") }}</button>
                <button type="submit" class="btn btn--base btn-loading ">{{ __("Approved") }}</button>
            </div>
        </form>
        </div>
    </div>
</div>

<div class="modal fade" id="rejectModal" tabindex="-1" >
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header p-3" id="rejectModalLabel">
                <h5 class="modal-title">{{ __("Rejection Confirmation") }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="modal-form" action="{{ route('admin.service.rejected') }}" method="POST">
                    @csrf
                    @method("PUT")
                    <div class="row mb-10-none">
                        <div class="col-xl-12 col-lg-12 form-group">
                            <input type="hidden" name="id" value={{ @$data->id }}>
                            @include('admin.components.form.textarea',[
                                'label'         => __('Explain Rejection Reason').'*',
                                'name'          => 'reject_reason',
                                'value'         => old('reject_reason')
                            ])
                        </div>
                    </div>
                    <input type="hidden" name="id" value="">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn--danger" data-bs-dismiss="modal">{{ __("Cancel") }}</button>
                <button type="submit" class="btn btn--base">{{ __("Confirm") }}</button>
            </div>
        </form>
        </div>
    </div>
</div>


@endsection


@push('script')
    <script>

        (function ($) {
            "use strict";
            $('.approve-btn').on('click', function () {
                var modal = $('#approvedModal');

                var id = $(this).data('id');
                $("#approvedModal input[name='id']").val(id);
                modal.modal('show');
            });


            $('.reject-btn').on('click', function () {
                var modal = $('#rejectModal');
                var id = $(this).data('id');
                $("#rejectModal input[name='id']").val(id);
                modal.modal('show');
            });
        })(jQuery);

    </script>

@endpush
