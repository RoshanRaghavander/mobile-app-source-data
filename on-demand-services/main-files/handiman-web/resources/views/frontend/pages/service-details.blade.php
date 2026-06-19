@extends('frontend.layouts.master')

@push("css")

@endpush

@section('content')


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    start Cart-menu
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
@include('frontend.partials.cart')
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Cart-menu
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start bdt-scrollnav
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="add-header-gap pt-80 pb-40">
    <div class="container-fluid">
        <div class="service-details-nav-btn-area">
            <div class="service-details-nav-btn-wrapper">
                <ul class="service-details-nav-btn-list">
                    <li>
                        <a class="active"><i class="fas fa-tv me-1"></i> {{ __("Overview") }}</a>
                    </li>
                    <li>
                        <a href="{{ route('service.review',$service->id) }}"><i class="fab fa-rocketchat me-1"></i> {{ __("Comments") }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End bdt-scrollnav
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Overview Sention
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="overview-section pt-30 pb-100">
    <div class="container">
        <div class="row mb-30-none">
            <div class="col-lg-8 col-md-12 col-sm-12 mb-30">
                <div class="overview-area">
                    <div class="overview-content">
                        <div class="content-item-wrapper">
                            <div class="content-item">
                                <h3 class="title-main"><i class="fas fa-info-circle"></i> {{ $service->service_name }} </h3>
                            </div>

                            <div class="content-item">
                                {!! $service->details !!}
                                <br>
                                {{-- If show Cart Details --}}
                                {{-- {{ Cart::content(); }} --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('frontend.partials.service-details-card')

        </div>
    </div>
</div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Overview Sention
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    start Modal
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="modal fade" id="cart_modal" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="payment-form-modal-wrapper">
            <form class="payment-form-form" action="{{ route("service.add-to-cart.second") }}" method="post">
                @csrf
                <input type="hidden" name="service_id" value="{{ $service->id }}">
                <input type="hidden" name="service_qty" value="{{ $service->id }}">
                <div class="date-select-wrapper">
                    <h4 class="title"><i class="fas fa-info"></i> Warning...!</h4>
                </div>
                <div class="content mt-20">
                    <p>{{ __("You Can't Add to cart different vendor services at a time, are you sure to remove previous Cart Data") }}</p>
                </div>
                <div class="btn-area mt-20">
                    <button class="btn--base small w-100" type="submit">{{ __("YES") }} <i class="fas fa-check-circle ms-1"></i></button>
                </div>
            </form>
        </div>
      </div>
    </div>
  </div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Modal
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


@endsection


@push("script")
    <script>


        $(document).ready(function() {
          // Define the initial price and quantity
          var price = parseFloat($("#price").text()); // Parse the price as a float

          var quantity = 1;

          // Function to update the total price
          function updateTotalPrice() {
            var totalPrice = price * quantity;
            $('#price').text(totalPrice.toFixed(2)); // Use toFixed to limit decimal places
            $('#quantity').text(quantity);
          }

          // Increment quantity when the "+" icon is clicked
          $('.inc.qtybutton').click(function() {
            quantity++;
            $('input.product-plus-minus-box').val(quantity);
            updateTotalPrice();
          });

          // Decrement quantity when the "-" icon is clicked
          $('.dec.qtybutton').click(function() {
            if (quantity > 1) {
              quantity--;
              $('input.product-plus-minus-box').val(quantity);
              updateTotalPrice();
            }
          });
        });



    </script>
@endpush
