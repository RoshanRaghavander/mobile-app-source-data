<div class="col-lg-4 col-md-12 col-sm-12 mb-30">
    <div class="service-details-price-area unsticky">
        <h3 class="price-title"><i class="fas fa-shopping-bag"></i> {{ __("Service Order") }}  </h3>
        <div class="service-details-price-content">

            <form method="POST" id="cartForm">

                <input type="hidden" id="service_id" name="id" value="{{ $service->id }}">
                <ul class="quantity-list">
                    <li class="list">
                        <div class="quantity-wrapper">
                            <span class="title">{{ $service->service_name }}</span>
                            <div class="product-plus-minus">
                                <div class="dec qtybutton">-</div>
                                <input class="product-plus-minus-box" style="padding-left: 2em" id="product_qty" type="number" name="service_qty" value="1">
                                <div class="inc qtybutton">+</div>
                            </div>
                        </div>

                        <div class="quantity-price-area">
                            <span class="text--dark">{{ $service->item }}</span>
                            <div class="quantity-price-right"> {{ $service->price }} <span>/{{ __("Unit") }} {{ get_default_currency_code() }}</span></div>
                        </div>
                    </li>
                    <li class="list">
                        <div class="quantity-wrapper">
                            <h6>{{ __("Service") }} <span id="quantity" class="text--base mb-0">1</span></h6>
                            <h5 class="text--base mb-0"><span id="price"> {{ $service->price }} </span> {{ get_default_currency_code() }}</h5>
                        </div>
                    </li>
                    <li class="list">
                        <button type="submit" class="btn--base w-100"> {{ __("Add To Cart") }} <i class="fas fa-plus-circle ms-1"></i></button>
                    </li>
                </ul>
            </form>


        </div>
    </div>
</div>





@push("script")
    <script>

        $(document).on("submit",'form#cartForm',function(e) {
            e.preventDefault();
            let form = new FormData(this);
            var qty = $("#product_qty").val();
            $.ajax({
                type: "post",
                url: "{{ route('service.add-to-cart') }}",
                data: new FormData(this),
                // dataType:'json',
                contentType:false,
                processData:false,
                success: function (response) {
                    console.log(response);
                    throwMessage('success',response.message.success);
                    location.reload();
                },
                error: function(xhr, ajaxOption, thrownError){
                    console.log(thrownError);
                    if(thrownError==='Unauthorized'){
                        window.location.replace("{{ route('user.login') }}");
                        return false;
                    }

                    $("input[name='service_qty']").val(qty);
                    $('#cart_modal').modal('show');

                },

            });

        });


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
