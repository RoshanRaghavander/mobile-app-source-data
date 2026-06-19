@extends('frontend.layouts.master')

@section('content')


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    start Cart-menu
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
@include('frontend.partials.cart')
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Cart-menu
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Overview Sention
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="empty-gap pt-80 pb-40"></div>

<form action="{{ route('service.order.submit') }}" method="post">
    @csrf
    <div class="overview-section pt-50 pb-120">
        <div class="container">
            <div class="row mb-30-none">
                <div class="col-lg-7 mb-30">
                    <div class="row mb-30-none">
                        <div class="col-lg-12 mb-30">
                            <div class="pickup-wrapper">
                                <div class="pickup-title-wrapper">
                                    <div class="icon-wrapper">
                                        <i class="fas fa-clock"></i>
                                        <h4 class="title">{{ __("Schedule") }}</h4>
                                    </div>
                                    <button type="button" class="service-payment-btn" data-bs-toggle="modal" data-bs-target=".bd-example-modal-lg"><i class="fas fa-edit"></i></button>
                                </div>
                                <span class="mb-3">{{ __("Expert Will Arrive At Your Given Address Within Very Soon") }}</span>
                                <div class="d-flex flex-wrap justify-content-start">
                                    <div class="checkout__details__section two d-flex align-items-baseline">
                                        <p class="m-0 small-text" id="showTime">{{ __("00.00 - 0.00 AM") }}</p>
                                    </div>
                                    <div class="checkout__details__section checkout__details__section--left-padding d-flex align-items-baseline">
                                        <p class="m-0 small-text" id="showDate">{{ __("Select Date") }}</p>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="schedule_time" value="">
                            <input type="hidden" name="schedule_date" value="">

                        </div>


                        <div class="col-lg-12 mb-30">
                            <div class="pickup-wrapper">
                                <div class="pickup-title-wrapper">
                                    <div class="icon-wrapper">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <h4 class="title">{{ __('Address') }}</h4>
                                    </div>
                                    <span class="as-span">{{ __('Expert Will Arrive At The Address Given Below') }}</span>
                                </div>

                                    <div class="row address-form">
                                        <div class="col-lg-12 form-group">
                                            <select name="address" id="address" class="form-control form--control select2-basic">
                                                @foreach ($my_address as $item)
                                                    <option value="{{ $item->id }}">{{ $item->address_type }} <span>({{ $item->address }})</span></option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-lg-12 form-group">
                                            <button data-bs-toggle="modal" data-bs-target=".address_add_modal" type="button" class="btn--base small"> {{ __('Add Address') }} <i class="fas fa-check-circle ms-1"></i></button>
                                        </div>
                                    </div>

                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-5 mb-30">
                    <div class="service-details-price-area unsticky">
                        <h3 class="price-title"><i class="fas fa-shopping-bag"></i> {{ __('Order Summary') }}</h3>
                        <div class="service-details-price-content">
                            <ul class="quantity-list">
                                @foreach ($cart as $item)
                                    <li class="list">
                                        <div class="quantity-wrapper">
                                            <span class="title">{{ $item->name }}</span>
                                        </div>
                                        <div class="quantity-price-area">
                                            <span>{{ $item->options->item }} <b>{{ $item->qty }}X</b></span>
                                            <h4>{{ $item->price }} {{ get_default_currency_code() }}</h4>
                                        </div>
                                    </li>
                                @endforeach


                                <li class="list">
                                    <div class="quantity-wrapper">
                                        <span class="title">{{ __("Subtotal") }}</span>
                                        <h4>{{ Cart::subtotal() }} {{ get_default_currency_code() }}</h4>
                                    </div>
                                    <div class="quantity-price-area">

                                        <span>{{ __("Fees Charge") }}</span>
                                        <h4><span class="p-1" id="fees_charge"> {{ $service_charge }}</span>{{ get_default_currency_code() }} </h4>
                                    </div>
                                    <div class="quantity-price-area">
                                        <span>{{ __("Discount") }}</span>
                                        <h4>
                                            <span id="coupon_discount">
                                                @if (Session::has('coupon'))
                                                {{ number_format(Session::get('coupon')['amount'],2) }}
                                                @else
                                                0
                                                @endif
                                            </span>
                                            {{ get_default_currency_code() }}
                                        </h4>
                                    </div>
                                </li>

                                <li class="list">
                                    @if (Session::has('coupon'))
                                        <div class="quantity-wrapper">
                                            <h6>{{ __("Amount To Be Paid") }}</h6>
                                            <h5 class="text--base mb-0"> <span id="couponMainAmount">{{ number_format(Session::get('coupon')['main_balance'],2)  }}</span> {{ get_default_currency_code() }} </h5>
                                        </div>
                                    @else
                                        <div class="quantity-wrapper">
                                            <h6>{{ __("Amount To Be Paid") }}</h6>
                                            <h5 class="text--base mb-0"> <span id="couponMainAmount">{{ Cart::total()+$service_charge }}</span> {{ get_default_currency_code() }}  </h5>
                                        </div>
                                    @endif

                                </li>


                                <li class="list">
                                    @if (!Session::has('coupon'))
                                        <div class="form-group">
                                            <label class="voucher-label">{{ __('Do You Have Any Voucher') }} <span class="text--base">?</span> <input type="checkbox"></label>
                                            <div class="voucher-apply-wrapper coupon_wrp">
                                                <input type="text" class="form-control form--control" name="coupon" placeholder="Enter Copon Code">
                                                <div class="voucher-apply-btn text-end">
                                                    <button type="button" id="applyCoupon" class="btn--base e-small mt-20"> {{ __("Apply Copon") }} <i class="fas fa-check-circle ms-1"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="form-group mt-30">
                                        <label><i class="fas fa-shopping-basket text--base me-1"></i> {{ __("Select Payment Method") }} </label>
                                        <div class="shedule-option">
                                            <div class="shedule-item w-50">
                                                <div class="shedule-inner">
                                                    <input type="radio"  name="payment_type" value="cash_on_delivery" class="hide-input" id="cash">
                                                    <label for="cash" class="package--amount">
                                                        <strong>{{ __("Cash On Delivery") }}</strong>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="shedule-item w-50">
                                                <div class="shedule-inner">
                                                    <input type="radio" name="payment_type" class="hide-input" id="online_payment" value="online_payment">
                                                    <label for="online_payment" class="package--amount">
                                                        <strong>{{ __("Online Payment") }}</strong>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="payment-method-select mt-20" id="payment-method-select2">
                                            <select class="form--control select2 w-100" id="payment-method-select" name="currency">
                                                <option value="my_wallet">{{ __("My Wallet") }}</option>
                                                @foreach ($payment_gateways_currencies ?? [] as $item)

                                                        <option
                                                            value="{{ $item->alias  }}"
                                                            data-currency="{{ $item->currency_code }}"
                                                            data-min_amount="{{ $item->min_limit }}"
                                                            data-max_amount="{{ $item->max_limit }}"
                                                            data-percent_charge="{{ $item->percent_charge }}"
                                                            data-fixed_charge="{{ $item->fixed_charge }}"
                                                            data-rate="{{ $item->rate }}"
                                                            >
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </select>
                                        </div>
                                        <div class="confirm-btn mt-30">
                                            @if (Cart::count()>0)
                                                <button type="submit" class="btn--base w-100"> {{ __("Confirm") }} <i class="fas fa-arrow-alt-circle-right ms-1"></i></button>
                                            @else
                                                <a style="cursor: not-allowed;opacity: 0.5" class="btn--base w-100 disabled-link">{{ __("Confirm") }}<i class="fas fa-arrow-alt-circle-right ms-1"></i></a>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</form>


    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Overview Sention
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        start Schedule date & time Modal
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="selected_date_modal">
        <div class="modal-dialog modal-dialog-centered modal-lg" id="myLargeModalLabel">
            <div class="modal-content">
                <div class="payment-form-modal-wrapper">
                    <div class="payment-form-form">
                        <div class="row">
                            @php
                                $currentDate = \Carbon\Carbon::now();
                                $todaysDate     = \Carbon\Carbon::now()->format('d-M-Y');
                                $cart = Cart::content();
                                $currentVendorId = '';
                                foreach ($cart as $item) {
                                    $currentVendorId = $item->options->get('vendor_id');
                                }
                                $schedule_date = DB::table('service_date_schedules')->where('vendor_id',$currentVendorId)->first(); // how many date show
                                $vendor_timeSchedule = DB::table('service_schedules')->where('vendor_id',$currentVendorId)->get();
                            @endphp
                            <div class="col-lg-12 form-group">
                                <div class="date-select-wrapper">
                                    <h4 class="title"><i class="fas fa-calendar-alt"></i> {{ __("Select Your Prefer Date") }}</h4>
                                    <div class="col-sm-2 d-flex">
                                        <span class="todays-date d-none">{{ $todaysDate }}</span>
                                        <select id="selected_date" name="schedule_date" class="date form--control schedule_date nice-select">
                                            <option value="">{{ __('Select Date') }}</option>
                                            @for ($i = 0; $i < @$schedule_date->count_date; $i++)
                                                <option value="{{ $currentDate->format('d-M-Y') }}">
                                                    {{ $currentDate->format('d-M-Y') }} {{-- ({{ $currentDate->format('l') }}) --}}
                                                </option>
                                                @php
                                                    $currentDate->addDay();
                                                @endphp
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                            </div>
                            @php
                                $current_time  = now()->setTimeZone($basic_settings->timezone)->format('H:i');
                            @endphp
                    
                            <div class="col-lg-12 form-group">
                                <input type="hidden" class="current_time" value="{{ $current_time }}">
                                <input type="hidden" class="json_time" value="{{ json_encode($vendor_timeSchedule) }}">
                                <div class="shedule-options schedule_time_option" id="">

                                </div>
                            </div>
                            <div class="col-lg-12">
                                <button type="button" class="btn--base small" data-bs-dismiss="modal"> {{ __("Confirm") }} <i class="fas fa-check-circle ms-1"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Schedule date & time Modal
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->





<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    start add address Modal
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="modal fade bd-example-modal-lg address_add_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" id="mySmallModalLabel">
      <div class="modal-content">
        <div class="payment-form-modal-wrapper">
            <form action="" class="payment-form-form" id="address_form" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-12 form-group">
                        <div class="date-select-wrapper">
                            <h4 class="title"><i class="fas fa-pen-nib"></i> {{ __("Save Your Address") }} </h4>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="row justify-content-center mb-10-none">
                                    <div class="col-lg-12 form-group">
                                        <label><i class="fas fa-map-marked-alt text--base me-1"></i>{{ __("Address") }} <span class="text--base">*</span></label>
                                        <input type="text" name="address" class="form--control" placeholder="Type.." required>
                                    </div>
                                    <div class="col-lg-12 form-group">
                                        <label><i class="fas fa-building text--base me-1"></i> {{ ("Flat / Building / Landmark") }} (<span class="text--base">{{ ("Optional") }}</span>)</label>
                                        <input type="text" name="landmark" class="form--control" placeholder="House Number">
                                    </div>
                                    <div class="col-lg-12 form-group">
                                        <label><i class="fas fa-building text--base me-1"></i> {{ ("Phone") }} <span class="text--base">*</span></label>
                                        <input type="text" name="mobile" class="form--control" placeholder="Type Nhone Number" required>
                                    </div>
                                    <div class="col-lg-12 form-group">
                                        <label><i class="fas fa-check-circle text--base me-1"></i> {{ ("Save As") }} <span class="text--base">*</span></label>
                                        <select class="form--control select2-basic" name="address_type" required>
                                            <option value="">{{ __("Select") }}</option>
                                            <option value="Home">{{ __("Home") }}</option>
                                            <option value="Work">{{ __("Work") }}</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-12 form-group">
                                        <label><i class="fas fa-link text--base me-1"></i> {{ ("Google embeded link") }} <span class="text--base">(<a href="https://developers.google.com/maps/documentation/embed/embedding-map" target="_blank">{{ __("Learn More ") }}</a>)</span></label>
                                        <textarea name="google_map" id="" cols="30" rows="4"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <button type="submit" class="btn--base small">{{ __("Confirm") }} <i class="fas fa-check-circle ms-1"></i></button>
                    </div>
                </div>
            </form>
        </div>
      </div>
    </div>
  </div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End add address Modal
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->



@endsection


@push("script")
    <script>


        $(document).ready(function () {
            $(document).on('click', '.schedule', function () {
                let schedule_time = $(this).data('time');
                console.log(schedule_time);
                $('#showTime').text(schedule_time);
                $('input[name="schedule_time"]').val(schedule_time);
            });
        });

        $(document).ready(function () {
            $('.schedule_date').on('change', function () {
                let schedule_date = $(this).val();

                if (schedule_date === '') {
                    $('#showDate').text("Select Date");
                    return false;
                }
                $('#showDate').text(schedule_date);
                $('input[name="schedule_date"]').val(schedule_date);

            });
        });


        $(document).on('submit','#address_form', function(e){
            e.preventDefault();
            $('.modal').modal('hide');
            let form = new FormData(this);
            let url = "{{ route('checkout.address-save') }}"
            let message = "Address Added successful";
            $.ajax({
                type: "post",
                url: url,
                data: form,
                contentType:false,
                processData:false,
                success: function(response) {
                    console.log(response);
                    $("#address").html(response);
                    throwMessage('success',[message]);
                    // addressFetch()
                },

            });

        });


        // copon
        $(document).on('click','#applyCoupon', function(e){
            e.preventDefault();
            let coupon = $('.coupon_wrp input[name="coupon"]').val();
            let url = "{{ route('checkout.coupon.apply') }}"
            $.ajax({
                type: "post",
                url: url,
                data: {
                    _token: _token,
                    coupon: coupon,
                },
                success: function (data) {
                    $('#couponMainAmount').text(data.data.main_amount);
                    $('#coupon_discount').text(data.data.discount);
                    $('#fees_charge').text(data.data.fees);
                    // $('#contact-form')[0].reset();
                    throwMessage('success',data.message.success);
                },
                error: function(xhr, ajaxOption, thrownError){
                    var errorObj = JSON.parse(xhr.responseText);
                    console.log(errorObj.message.error);
                    throwMessage('error',errorObj.message.error);
                },

            });

        });


        $(document).ready(function(){
            var selectedDate    = $('.date').val();
            var todaysDate      = $('.todays-date').text();
            var currentTime     = $('.current_time').val();
            var jsonTimeValue = $(".json_time").val();
            var data = JSON.parse(jsonTimeValue);
            run(selectedDate,todaysDate,currentTime,data);

        });

        $('.date').on('change',function(){
            var selectedDate    = $(this).val();
            var todaysDate      = $('.todays-date').text();
            var currentTime     = $('.current_time').val();
            var jsonTimeValue = $(".json_time").val();
            var data = JSON.parse(jsonTimeValue);
            $('.shedule-options').html('');

            run(selectedDate,todaysDate,currentTime,data);

        });

        function run(selectedDate,todaysDate,currentTime,data){

            $.each(data,function(index,item){
                var startTime            = item.start_time;
                var disabled            = currentTime > startTime ? 'disabled' : '';
                var disableClassName    = disabled === 'disabled' ? 'danger' : '';
                var textClass           = disabled === 'disabled' ? 'text--disable' : '';
                var itemData            = '';

                if(todaysDate == selectedDate){
                    itemData    += `
                    <div class="shedule-item">
                        <div class="shedule-inner ${disableClassName}">
                            <input type="radio" name="schedule" class="hide-input schedule" value="${item.id}" id="shedule_${item.id}" ${disabled} data-time="${convertTo12HourFormat(item.start_time)} - ${convertTo12HourFormat(item.end_time)}">
                            <label for="shedule_${item.id}" class="package--amount">
                                <strong class="${textClass}">${convertTo12HourFormat(item.start_time)} - </strong>
                                <strong class="${textClass}">${convertTo12HourFormat(item.end_time)}</strong>
                            </label>
                        </div>
                    </div>
                    `;
                    $('.schedule_time_option').append(itemData);
                }else{
                    itemData    += `
                    <div class="shedule-item">
                        <div class="shedule-inner">
                            <input type="radio" name="schedule" class="hide-input schedule" value="${item.id}" id="shedule_${item.id}" data-time="${convertTo12HourFormat(item.start_time)} - ${convertTo12HourFormat(item.end_time)}">
                            <label for="shedule_${item.id}" class="package--amount">
                                <strong>${convertTo12HourFormat(item.start_time)} - </strong>
                                <strong>${convertTo12HourFormat(item.end_time)}</strong>
                            </label>
                        </div>
                    </div>
                    `;
                    $('.schedule_time_option').append(itemData);
                }

            });
        }

        function convertTo12HourFormat(time) {
            const [hours, minutes] = time.split(":");
            let formattedHours = parseInt(hours);
            const ampm = formattedHours >= 12 ? 'PM' : 'AM';
            formattedHours = formattedHours % 12 || 12;
            return `${formattedHours}:${minutes} ${ampm}`;
        }

    </script>


    <script>
        $('#payment-method-select').select2({
            dropdownParent: $('#payment-method-select2')
        });
    </script>
@endpush
