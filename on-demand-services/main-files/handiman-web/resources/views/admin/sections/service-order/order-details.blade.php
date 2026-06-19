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
                        <li class="two">{{__("TRX ID")}}: <span>{{ @$data->trx_id }}</span></li>
                        <li class="three">{{ __("username") }}: <span><a href="{{ setRoute('admin.users.details',@$data->user->username) }}">{{ @$data->user->username }}</a></span></li>
                        <li class="four">{{ __("Method") }}: {{-- <span>{{ @$data->currency->name ?? 'Cash On Dalivery'}}</span> --}}
                            @if (@$data->details->payment_type == "cash_on_delivery")
                                <span> {{ __("Cash On Delivery") }} </span>
                            @else
                                @if (@$data->payment_gateway_currency_id)
                                    <span>{{ @$data->currency->name  }}</span>
                                @else
                                    <span> {{ __("My Wallet") }} </span>
                                @endif
                            @endif
                        </li>
                        <li class="five">{{ __("Amount") }}: <span>{{ number_format(@$data->request_amount,2) }} {{ get_default_currency_code() }}</span></li>
                    </ul>
                </div>

                <div class="col-xl-4 col-lg-4 form-group">
                    <div class="user-profile-thumb">
                        <img src="{{ get_image($data->user->image,'user-profile') }}" alt="user">
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 form-group">
                    <ul class="user-profile-list two">
                        <li class="one">{{__("Charge")}}: <span>{{ number_format(@$data->total_charge,2) }} {{ get_default_currency_code() }}</span></li>
                        <li class="two">{{__("Discount")}}: <span>{{ number_format(@$data->discount,2) }} {{ get_default_currency_code() }}</span></li>
                        <li class="three">{{ __("Type") }}: <span>{{ __('SERVICE-ODRDER')}} </span></li>
                        <li class="four">{{ __("Payable") }}: <span>{{ number_format(@$data->payable,2) }} {{ @$data->currency->currency_code ?? get_default_currency_code() }}</span></li>
                    </ul>
                </div>
            </div>
        </form>
    </div>
</div>
<br>

<h6 class="title">{{ __("Order Details") }}</h6> <hr>
<div class="table-area mt-20">
    <div class="table-wrapper">
        <div class="table-header">
            <h5 class="title">{{ __("Order Details") }}</h5>
            <div class="table-btn-area"></div>
        </div>
        <div class="table-responsive">
            <table class="custom-table currency-search-table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">{{ __("Service Name") }}</th>
                        <th scope="col">{{ __("Quantity") }}</th>
                        <th scope="col">{{ __("Vendor") }}</th>
                        <th scope="col">{{ __("ORDER BY") }}</th>
                        <th scope="col">{{ __("Price") }}</th>
                        <th scope="col">{{ __("Total") }}</th>
                        <th scope="col">{{ __("Reject Reason") }}</th>
                        <th scope="col">{{ __("Status") }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data->orderDetailsInfo as $item)
                        <tr>
                            <th scope="row">{{ $loop->index+1 }}</th>
                            <td>{{ @$item->service_name}}</td>
                            <td>{{ @$item->quantity }}</td>
                            <td>{{ @$item->vendor->firstname }} {{ @$item->vendor->lastname }}</td>
                            <td>{{ @$item->user->firstname }} {{ @$item->user->lastname}}</td>
                            <td>{{ get_amount(@$item->single_price) }} {{ get_default_currency_code() }}</td>
                            <td>{{ @$item->single_price * $item->quantity }} {{ get_default_currency_code() }}</td>
                            <td>{{ @$item->transaction->reject_reason }}</td>
                            <td><span class="{{ @$item->transaction->stringStatus->class }}">{{ @$item->transaction->stringStatus->value }}</span></td>

                        </tr>
                    @endforeach


                </tbody>
            </table>

        </div>
    </div>
</div>



<div class="modal fade" id="rejectModal" tabindex="-1" >
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header p-3" id="rejectModalLabel">
                {{-- <h5 class="modal-title">Rejection Confirmation ( <span class="fw-bold text-danger">{{ number_format(@$data->request_amount,4) }} {{ get_default_currency_code() }}</span> )</h5> --}}
                <h5 class="modal-title">{{ __("Rejection Confirmation") }} </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="modal-form" action="{{ route('admin.service.order.rejected') }}" method="POST">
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
