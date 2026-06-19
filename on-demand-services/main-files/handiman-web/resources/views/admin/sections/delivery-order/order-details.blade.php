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
        'active' => __('Del Order Details'),
    ])
@endsection

@section('content')

<div class="custom-card">
    <div class="card-header">
        <h6 class="title">{{ __("Del Order Details") }}</h6>
    </div>
    <div class="card-body">
        <form class="card-form">
            <div class="row align-items-center mb-10-none">
                <div class="col-xl-4 col-lg-4 form-group">
                    <ul class="user-profile-list-two">
                        <li class="two">{{__("TRX ID")}}: <span>{{ @$data->trx_id }}</span></li>
                        <li class="three">{{ __("username") }}: <span><a href="{{ setRoute('admin.users.details',@$data->user->username) }}">{{ @$data->user->username }}</a></span></li>
                        <li class="four">{{ __("Method") }}:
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
                        <img src="{{ get_image($data->user->image,'user-profile') }}" alt="payment">
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 form-group">
                    <ul class="user-profile-list two">
                        <li class="one">{{__("Charge")}}: <span>{{ number_format(@$data->total_charge,2) }} {{ get_default_currency_code() }}</span></li>
                        <li class="three">{{ __("Status") }}: <span class="{{ @$data->stringStatus->class }}">{{ @$data->stringStatus->value }}</li>
                        <li class="four">{{ __("Payable") }}: <span>{{ number_format(@$data->payable,2) }} {{ @$data->currency->currency_code ?? get_default_currency_code() }}</span></li>
                    </ul>
                </div>
            </div>
        </form>

        <div class="table-area mt-20">
            <div class="table-wrapper">
                <div class="table-header">
                    <h5 class="title">{{ __("User Address") }}</h5>
                    <div class="table-btn-area"></div>
                </div>
                <div class="table-responsive">
                    <table class="custom-table currency-search-table">
                        <thead>
                            <tr>
                                <th scope="col">{{ __("Address") }}</th>
                                <th scope="col">{{ __("Landmark") }}</th>
                                <th scope="col">{{ __("Address Type") }}</th>
                                <th scope="col">{{ __("Phone") }}</th>
                                <th scope="col">{{ __("Schedule Time") }}</th>
                                <th scope="col">{{ __("Schedule Date") }}</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr>
                                <td>{{ @$data->details->address }}</td>
                                <td>{{ @$data->details->landmark }}</td>
                                <td>{{ @$data->details->address_type }}</td>
                                <td>{{ @$data->details->phone }}</td>
                                <td>{{ @$data->details->schedule_time}}</td>
                                <td>{{ @$data->details->schedule_date}}</td>
                                <td>
                                    <span class="d-none" id="details"> {{ @$data->details->details }} </span>
                                    <span class="d-none" id="google_map"> {{ @$data->details->google_map }}</span>
                                </td>
                                <td> <button class="viewModal btn--base"> {{ __("View") }} </button> </td>
                            </tr>

                        </tbody>
                    </table>

                </div>
            </div>
        </div>

        <div class="table-area mt-20">
            <div class="table-wrapper">
                <div class="table-header">
                    <h5 class="title">{{ __("Delivery Address") }}</h5>
                    <div class="table-btn-area"></div>
                </div>
                <div class="table-responsive">
                    <table class="custom-table currency-search-table">
                        <thead>
                            <tr>
                                <th scope="col">{{ __("Address") }}</th>
                                <th scope="col">{{ __("Full Address") }}</th>
                                <th scope="col">{{ __("Phone") }}</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr>
                                <td>{{ @$data->details->shortaddress }}</td>
                                <td>{{ @$data->details->fulladdress }}</td>
                                <td>{{ @$data->details->delivery_phone }}</td>
                            </tr>

                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>
<br>

{{-- <h6 class="title">{{ __("Order Details") }}</h6> <hr> --}}

<div class="table-area mt-20">
    <div class="table-wrapper">
        <div class="table-header">
            <h5 class="title">Order Details</h5>
            <div class="table-btn-area"></div>
        </div>
        <div class="table-responsive">
            <table class="custom-table currency-search-table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">{{ __("Service Name") }}</th>
                        <th scope="col">{{ __("Brand Name") }}</th>
                        <th scope="col">{{ __("Quantity") }}</th>
                        <th scope="col">{{ __("Size") }}</th>
                        <th scope="col">{{ __("Price") }}</th>
                        <th scope="col">{{ __("Shop") }}</th>
                        <th scope="col">{{ __("Shop Address") }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach (@$data->details->order_details as $item)
                        <tr>
                            <th scope="row">{{ $loop->index+1 }}</th>
                            <td>{{ @$item->name}}</td>
                            <td>{{ @$item->brand_name}}</td>
                            <td>{{ @$item->quantity }}</td>
                            <td>{{ @$item->size }}</td>
                            <td>{{ @$item->price }}</td>
                            <td>{{ @$item->shop }}</td>
                            <td>{{ @$item->shop_address }}</td>

                        </tr>
                    @endforeach


                </tbody>
            </table>

        </div>
    </div>
</div>




@if ($data->status == 2)
    <div class="product-sales-btn">
        <button data-id="{{ $data->id }}" class="approve-btn w-100 btn btn--base"> {{ __("Approve") }} </button>
        <button data-id="{{ $data->id }}" class="bg--danger btn--base reject-btn w-100"> {{ __("Reject") }} </button>
    </div>
@elseif ($data->status == 5)
    <a href="{{ route("admin.delivery.order.sure.complete",$data->id) }}" class="w-100 mt-3 btn btn--base"> {{ __("Complete") }} </a>
@endif



<div class="modal fade" id="approvedModal" tabindex="-1" >
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header p-3" id="approvedModalLabel">
                <h5 class="modal-title">{{ __("Approved Confirmation") }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="modal-form" action="{{ route('admin.delivery.order.approved') }}" method="POST">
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
                <h5 class="modal-title">{{ __("Rejection Confirmation") }} </h5>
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
                                'label'         => __('Explain Rejection Reason'),"*",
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


<div class="modal fade" id="contactMessageModal" tabindex="-1" >
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header p-3" id="contactMessageModalLabel">
                <h5 class="modal-title">{{ __("More Informations") }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <span> <b> {{ __("Additional Note") }} </b></span>
                <p class="details"></p>
                <span> <b>{{ __("Google Map") }}</b></span>
                <p class="google_map"></p>
            </div>
        </div>
    </div>
</div>


@endsection


@push('script')
    <script>

        $(document).ready(function () {
            $('.viewModal').on('click', function () {
                var details = $('#details').text();
                var google_map = $('#google_map').text();
                $('#contactMessageModal .details').text(details);
                $('#contactMessageModal .google_map').text(google_map);

                var modal = $('#contactMessageModal');
                modal.modal('show');
            });
        });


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
