<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start cart button
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<button class="cart-main-btn">
    <i class="las la-shopping-cart"></i>
</button>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End cart button
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    start Cart-menu
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="cart-side-menu">
    <div class="cart-side-menu-logo-area">
        <h3 class="title"><i class="fas fa-shopping-bag"></i> {{ __("Cart") }}</h3>
        <span class="cart-side-menu-cross"><i class="las la-times"></i></span>
    </div>
    <ul class="cart-side-menu-list">
        @php
            $cart = Cart::content();
        @endphp

            @foreach($cart as $details)
                <li>
                    <div class="cart-item">
                        <div class="cart-item-wrapper">
                            <div class="cart-thumb">
                                <img src="{{ get_image('frontend/images/service/'.$details->options->thumbnail) }}" alt="cart">
                            </div>
                            <div class="cart-content">
                                <div class="title-area">
                                    <h6 class="title">{{ $details->name }}</h6>
                                    <span>{{ $details->options->item }}</span>
                                    <span class="text--warning">({{ $details->qty }})</span>
                                    <h6 class="price text--base">{{ $details->price }} {{ get_default_currency_code() }}</h6>
                                </div>
                            </div>
                        </div>
                        <button id="{{ $details->rowId }}" class="cart-trash-btn cart_remove"><i class="las la-trash-alt"></i></button>
                    </div>
                </li>
            @endforeach


        <li>
            @if (Cart::count()>0)
                <a href="{{ route('service.checkout')}}" class="btn--base small w-100"> {{ __('Checkout') }} <i class="fas fa-arrow-alt-circle-right ms-1"></i></a>
            @else
                <a style="cursor: not-allowed;opacity: 0.5" class="btn--base small w-100 disabled-link"> {{ __('Checkout') }} <i class="fas fa-arrow-alt-circle-right ms-1" ></i></a>
            @endif
        </li>
    </ul>
</div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Cart-menu
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

@push("script")
<script>
    $(".cart_remove").click(function(){
        var actionRoute =  "{{ setRoute('service.cart.remove') }}";
        var target = $(this).attr('id');
        var message     = "Are you sure to delete this cart";

        openRemoveAlertModal(actionRoute,target,message);


          function laravelCsrf() {
            return $("head meta[name=csrf-token]").attr("content");
          }

          function openRemoveAlertModal(URL,target,message,actionBtnText = "Remove",method = "DELETE"){
            if(URL == "" || target == "") {
                return false;
            }
            if(message == "") {
              message = "Are you sure to delete ?";
            }
            var method = `<input type="hidden" name="_method" value="${method}">`;
            openModalByContent(
                {
                    content: `<div class="card modal-alert border-0">
                                <div class="card-body">
                                    <form method="POST" action="${URL}">
                                        <input type="hidden" name="_token" value="${laravelCsrf()}">
                                        ${method}
                                        <div class="head mb-3">
                                            ${message}
                                            <input type="hidden" name="target" value="${target}">
                                        </div>
                                        <div class="foot d-flex align-items-center justify-content-between">
                                            <button type="button" class="modal-close btn btn--info btn--base">Close</button>
                                            <button type="submit" class="alert-submit-btn btn btn--base bg-danger btn-loading">${actionBtnText}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>`,
                },
            );
          }

          function openModalByContent(data = {
            content:"",
            animation: "mfp-zoom-in",
            size: "medium",
          }) {
            $.magnificPopup.open({
              removalDelay: 500,
              items: {
                src: `<div class="white-popup mfp-with-anim ${data.size ?? "medium"}">${data.content}</div>`, // can be a HTML string, jQuery object, or CSS selector
              },
              callbacks: {
                beforeOpen: function() {
                  this.st.mainClass = "mfp-zoom-in";
                },
                open: function() {
                  var modalCloseBtn = this.contentContainer.find(".modal-close");
                  $(modalCloseBtn).click(function() {
                    $.magnificPopup.close();
                  });
                },
              },
              midClick: true,
            });
          }



    });
</script>
@endpush
