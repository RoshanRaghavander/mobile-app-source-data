@extends('user.layouts.master')

@section('breadcrumb')
    @include('user.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("user.dashboard"),
        ]
    ], 'active' => __("Service Order")])
@endsection

@section('content')


<div class="dashboard-header-wrapper">
    <h3 class="title">{{ @$page_title }}</h3>
</div>
<div class="row mb-30-none">
    @forelse ($transactions as $item)
        <div class="col-lg-12 mb-30">
            <div class="service-order-wrapper">
                <div class="service-order-header">
                    <div class="title-area">
                        <h5 class="title">{{ __("Order") }}
                            <span>#{{ $item->trx_id }}</span>

                            @if ($item->details->payment_type == "cash_on_delivery")
                                <span class="text-warning"> {{ __("Cash On Delivery") }} </span>

                            @else
                                @if ($item->payment_gateway_currency_id)
                                    <span class="text-warning">{{ $item->currency->name  }}</span>
                                @else
                                    <span class="text-warning"> {{ __("My Wallet") }} </span>
                                @endif
                            @endif

                        </h5>
                        <p>{{ __("Placed on") }}  {{ date('d-M-Y', strtotime($item->created_at)) }}</p>
                    </div>
                    <div class="service-header-btn-area">
                        <a href="{{ route('user.transaction.service.order.manage',$item->id) }}"><i class="las la-cog"></i> {{ __('Manage') }} </a>
                    </div>
                </div>
                <div class="service-order-item-wrapper">
                    @php
                        $order_details = App\Models\Admin\ServiceOrderDetails::where('transaction_id',$item->id)->get()
                    @endphp
                    @foreach (@$order_details as $detail)
                        <span class="d-none reject_reason">{{ @$detail->reject_reason }}</span>
                        <div class="service-order-item">
                            <div class="thumb-wrapper">
                                @php
                                    $service_image = DB::table('vendor_services')->where('id',$detail->service_id)->first();
                                @endphp
                                <div class="thumb-area">
                                    <img src="{{ get_image(@$service_image->thumbnail,'service')}}" alt="service">
                                </div>
                                <div class="thumb-content">
                                    <h6 class="title">{{ @$detail->service_name }}</h6>
                                </div>
                            </div>
                            <h6 class="servide-order-quantity">{{ __("Qty") }}: {{ @$detail->quantity }}</h6>
                            <h6 class="servide-order-quantity">{{ __("") }}
                                <span class="{{ @$detail->transaction->stringStatus->class }}">{{ @$detail->transaction->stringStatus->value }}</span>
                            </h6>
                            <h6 class="servide-order-quantity">{{ __("Price") }}: {{ number_format(@$detail->single_price , 2) }} {{ get_default_currency_code() }} </h6>
                            {{-- @if ($item->status==3)
                                <button class="bg-danger text-white rounded contactMessageBtn"> <i class="las la-info-circle"></i> </button>
                            @endif --}}

                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-primary text-center">
                {{ __("No Record Found!") }}
            </div>
        </div>
    @endforelse
</div>


<div class="modal fade" id="contactMessageModal" tabindex="-1" >
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header p-3" id="contactMessageModalLabel">
                <h5 class="modal-title">{{ __("Reject Reason") }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <p class="message"></p>
            </div>
        </div>
    </div>
</div>

@endsection


@push('script')
    <script>
        $(document).ready(function () {
            $('.contactMessageBtn').on('click', function () {
                var reject_reason = $('.reject_reason').text();
                $('#contactMessageModal .message').text(reject_reason);

                var modal = $('#contactMessageModal');
                modal.modal('show');
            });
        });
    </script>
@endpush
