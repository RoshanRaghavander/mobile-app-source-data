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
        'active' => __('Delivery Order Logs'),
    ])
@endsection

@section('content')
    <div class="table-area">
        <div class="table-wrapper">
            <div class="table-header">
                <h5 class="title">{{ $page_title }}</h5>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __("Trx") }}</th>
                            <th>{{ __("User") }}</th>
                            <th>{{ __("Total Charge") }}</th>
                            <th>{{ __("Payable") }}</th>
                            <th>{{ __("Method") }}</th>
                            <th>{{ __("Reject Reason") }}</th>
                            <th>{{ __("Status") }}</th>
                            <th>{{ __("time") }}</th>
                            <th>{{ __("Action") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions  as $key => $item)
                            <tr>
                                <td>{{ @$item->trx_id }}</td>
                                <td> <a href="{{ setRoute('admin.users.details',@$item->user->username) }}"> {{ @$item->user->username }} </a> </td>
                                <td>{{ @$item->total_charge }} {{ get_default_currency_code() }}</td>
                                <td>{{ get_amount(@$item->payable,@$item->currency->currency_code) }}</td>
                                <td>
                                    @if (@$item->details->payment_type == "cash_on_delivery")
                                        <span class="text--info"> {{ __("Cash On Delivery") }} </span>
                                    @else
                                        @if (@$item->payment_gateway_currency_id)
                                            <span class="text--info">{{ @$item->currency->name  }}</span>
                                        @else
                                            <span class="text--info"> {{ __("My Wallet") }} </span>
                                        @endif
                                    @endif
                                </td>
                                <td>{{ @$item->reject_reason }}</td>
                                <td><span class="{{ @$item->stringStatus->class }}">{{ @$item->stringStatus->value }}</span></td>
                                <td>{{ date('d/m/Y H:i', strtotime($item->created_at)) }}</td>
                                <td>
                                    @include('admin.components.link.info-default',[
                                        'href'          => setRoute('admin.delivery.order.details', $item->id),
                                        'permission'    => "admin.delivery.order.details",
                                    ])

                                </td>

                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 9])
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ get_paginate($transactions) }}
        </div>
    </div>




    <div class="modal fade" id="approvedModal" tabindex="-1" >
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header p-3" id="approvedModalLabel">
                    <h5 class="modal-title">{{ __("Approved Confirmation") }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="modal-form" action="{{ route('admin.pickup.order.approved') }}" method="POST">
                        @csrf
                        @method("PUT")
                        <div class="row mb-10-none">
                            <div class="col-xl-12 col-lg-12 form-group">
                                <input type="hidden" name="id" value="">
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
                    {{-- <h5 class="modal-title">Rejection Confirmation ( <span class="fw-bold text-danger">{{ number_format(@$data->request_amount,4) }} {{ get_default_currency_code() }}</span> )</h5> --}}
                    <h5 class="modal-title">{{ __("Rejection Confirmation ") }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="modal-form" action="{{ route('admin.delivery.order.rejected') }}" method="POST">
                        @csrf
                        @method("PUT")
                        <div class="row mb-10-none">
                            <div class="col-xl-12 col-lg-12 form-group">
                                <input type="hidden" name="id" value={{ @$data->id }}>
                                @include('admin.components.form.textarea',[
                                    'label'         => 'Explain Rejection Reason*',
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
            $('.approvedBtn').on('click', function () {
                var modal = $('#approvedModal');

                var id = $(this).data('id');
                $("#approvedModal input[name='id']").val(id);
                modal.modal('show');
            });


            $('.rejectBtn').on('click', function () {
                var modal = $('#rejectModal');
                var id = $(this).data('id');
                $("#rejectModal input[name='id']").val(id);
                modal.modal('show');
            });
        })(jQuery);

    </script>
@endpush
