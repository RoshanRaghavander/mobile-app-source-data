<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AddToCartController;
use App\Http\Controllers\DeliveryOrderController;
use App\Http\Controllers\PickupOrderController;
use App\Http\Controllers\ServiceOrderController;


Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('city-get', 'cityGet')->name('city-get');
    Route::get('search', 'search')->name('search');
    Route::get('category/services/{id}', 'categoryService')->name('category.services');
    Route::get('about', 'about');
    Route::get('service', 'service')->name('service');
    Route::get('vendor-page', 'vendor')->name('vendor-page');
    Route::get('service/{id}', 'serviceDetails')->name('service.details');
    Route::get('service/review/{id}', 'serviceReview')->name('service.review')->middleware('auth');
    Route::post('service/review/save', 'serviceReviewSave')->name('service.review.save');

    Route::post('subscriber','subscriber')->name('subscriber');
    Route::get('change/{lang?}','changeLanguage')->name('lang');
    Route::get('delivery', 'delivery')->name('delivery');
    Route::get('blog', 'blog')->name('blog');
    Route::get('blog/details/{id}/{slug}','blogDetails')->name('blog.details');

    Route::get('contact', 'contact')->name('contact');
    Route::post('contact/store', 'contactStore')->name('contact.store');
    Route::get('about', 'about')->name('about');
    Route::get('useful-link/{slug}','usefulPage')->name('useful.link');


});

Route::controller(PickupOrderController::class)->group(function(){
    Route::get('/pickup', 'pickup')->name('pickup');
    Route::post('/pickup/save', 'pickupSave')->name('pickup.save')->middleware('auth');
    Route::get('/pickup/checkout', 'checkout')->name('pickup.checkout');
    Route::post('/pickup/delivery-address', 'deliveryAddress')->name('pickup.delivery.address');
    Route::post('/pickup/delivery-address/fetch', 'deliveryAddressFetch')->name('pickup.delivery.address.fetch');
    Route::post('/pickup/order/submit', 'pickupOrderSubmit')->name('pickup.order.submit');
    Route::get('/pickup/order/stripe/payment/success/{trx}','stripePaymentSuccess')->name('pickup.order.stripe.payment.success');

    //paypal
    Route::get("pickup/order/paypal/payment/cancel{trx}",'paypalPaymentCancel')->name('pickup.order.paypal.payment.cancel');
    Route::get('pickup/order/paypal/payment/success/{trx}','paypalPaymentSuccess')->name('pickup.order.paypal.payment.success');

    //flutterWave
    Route::get('pickup/order/flutterWave/payment/success/{trx}','flutterWavePaymentSuccess')->name('pickup.order.flutterWave.payment.success');

    // SSL commerze
    Route::post("pickup/order/sslcommerz/payment/cancel",'sslcommerzPaymentCancel')->name('pickup.order.sslcommerz.payment.cancel');
    Route::post('pickup/order/sslcommerz/payment/success','sslcommerzPaymentSuccess')->name('pickup.order.sslcommerz.payment.success');

    // Razor Pay
    Route::get('pickup/order/redirect/btn/checkout/{gateway}','redirectBtnPay')->name('pickup.order.payment.btn.pay');

    Route::get('pickup/order/success/response/{gateway}','successGlobal')->name('pickup.order.payment.global.success');
    Route::get('pickup/order/cancel/response/{gateway}','cancelGlobal')->name('pickup.order.payment.global.cancel');


    // POST Route For Unauthenticated Request
    Route::post('pickup/order/success/response/{gateway}', 'postSuccess')->name('pickup.order.payment.global.success')->withoutMiddleware(['auth','verification.guard','user.google.two.factor']);
    Route::post('pickup/order/cancel/response/{gateway}', 'postCancel')->name('pickup.order.payment.global.cancel')->withoutMiddleware(['auth','verification.guard','user.google.two.factor']);

    Route::post("pickup/order/global/payment/callback/{gateway}",'callback')->name('pickup.order.payment.callback')->withoutMiddleware(['web','auth','verification.guard','user.google.two.factor']);

    // paystack
    Route::get('pickup/order/paystack/callback/response','paystackCallback')->name('pickup.order.paystack.callback.response');

    // authorize payment
    Route::get('pickup/order/authorize-card-info/{identifier}','authorizeCardInfo')->name('pickup.order.authorize.card.info');
    Route::post('pickup/order/authorize-payment-submit/{identifier}','authorizePaymentSubmit')->name('pickup.order.authorize.payment.submit');

});

Route::controller(DeliveryOrderController::class)->group(function(){
    Route::get('/delivery', 'delivery')->name('delivery');
    Route::post('/delivery/save', 'deliverySave')->name('delivery.save')->middleware('auth');
    Route::get('/delivery/checkout', 'checkout')->name('delivery.checkout');
    Route::post('/delivery/delivery-address', 'deliveryAddress')->name('delivery.delivery.address');
    Route::post('/delivery/delivery-address/fetch', 'deliveryAddressFetch')->name('delivery.delivery.address.fetch');
    Route::post('/delivery/order/submit', 'deliveryOrderSubmit')->name('delivery.order.submit');
    Route::get('/delivery/order/stripe/payment/success/{trx}','stripePaymentSuccess')->name('delivery.order.stripe.payment.success');

    //paypal
    Route::get("delivery/order/paypal/payment/cancel{trx}",'paypalPaymentCancel')->name('delivery.order.paypal.payment.cancel');
    Route::get('delivery/order/paypal/payment/success/{trx}','paypalPaymentSuccess')->name('delivery.order.paypal.payment.success');

    //flutterWave
    Route::get('delivery/order/flutterWave/payment/success/{trx}','flutterWavePaymentSuccess')->name('delivery.order.flutterWave.payment.success');

    // SSL Commerz
    Route::post("delivery/order/sslcommerz/payment/cancel",'sslcommerzPaymentCancel')->name('delivery.order.sslcommerz.payment.cancel');
    Route::post("delivery/order/sslcommerz/payment/fail",'sslcommerzPaymentFail')->name('delivery.order.sslcommerz.payment.fail');
    Route::post('delivery/order/sslcommerz/payment/success','sslcommerzPaymentSuccess')->name('delivery.order.sslcommerz.payment.success');

    // Razor Pay
    Route::get('delivery/order/redirect/btn/checkout/{gateway}','redirectBtnPay')->name('delivery.order.payment.btn.pay');

    Route::get('delivery/order/success/response/{gateway}','successGlobal')->name('delivery.order.payment.global.success');
    Route::get('delivery/order/cancel/response/{gateway}','cancelGlobal')->name('delivery.order.payment.global.cancel');

    Route::post("delivery/order/global/payment/callback/{gateway}",'callback')->name('delivery.order.payment.callback')->withoutMiddleware(['web','auth','verification.guard','user.google.two.factor']);


    // POST Route For Unauthenticated Request
    Route::post('delivery/order/success/response/{gateway}', 'postSuccess')->name('delivery.order.payment.global.success')->withoutMiddleware(['auth','verification.guard','user.google.two.factor']);
    Route::post('delivery/order/cancel/response/{gateway}', 'postCancel')->name('delivery.order.payment.global.cancel')->withoutMiddleware(['auth','verification.guard','user.google.two.factor']);

    // paystack
    Route::get('delivery.order/paystack/callback/response','paystackCallback')->name('delivery.order.paystack.callback.response');


    // authorize payment
    Route::get('delivery/order/authorize-card-info/{identifier}','authorizeCardInfo')->name('delivery.order.authorize.card.info');
    Route::post('delivery/order/authorize-payment-submit/{identifier}','authorizePaymentSubmit')->name('delivery.order.authorize.payment.submit');


});



Route::controller(CheckoutController::class)->group(function(){
    Route::get('checkout/service', 'checkoutShow')->name('service.checkout')->middleware('auth');
    Route::post('checkout/address-save', 'addressSave')->name('checkout.address-save');
    Route::post('checkout/address-fetch', 'addressFetch')->name('checkout.address-fetch');
    Route::post('checkout/coupon/apply', 'applyCoupon')->name('checkout.coupon.apply');
    Route::post('service/order/place', 'orderPlace')->name('service.order.place');

});


// this route for add to cart
Route::controller(AddToCartController::class)->prefix("service")->name("service.")->group(function () {
    Route::post('add-to-cart', 'serviceAddToCart')->name('add-to-cart')->middleware('auth');
    Route::post('add-to-cart/second', 'serviceAddToCartSecond')->name('add-to-cart.second')->middleware('auth');
    Route::delete('cart/remove', 'cartRemove')->name('cart.remove');
});


Route::controller(ServiceOrderController::class)->prefix("service-order")->name("service.order.")->group(function(){
    Route::post('submit','submit')->name('submit');
    //stripe
    // Route::get('success/response/{gateway}','success')->name('payment.success');
    Route::get("cancel/response/{gateway}",'cancel')->name('payment.cancel');
    Route::get('stripe/payment/success/{trx}','stripePaymentSuccess')->name('stripe.payment.success');

    //paypal
    Route::get("paypal/payment/cancel{trx}",'paypalPaymentCancel')->name('paypal.payment.cancel');
    Route::get('paypal/payment/success/{trx}','paypalPaymentSuccess')->name('paypal.payment.success');

    //flutterWave
    Route::get("flutterWave/payment/cancel{trx}",'flutterWavePaymentCancel')->name('flutterWave.payment.cancel');
    Route::get('flutterWave/payment/success/{trx}','flutterWavePaymentSuccess')->name('flutterWave.payment.success');

    //SSL Commerze
    // Route::post("sslcommerz/payment/cancel",'sslcommerzPaymentCancel')->name('sslcommerz.payment.cancel')->middleware('web','auth','verification.guard','user.google.two.factor');
    Route::post("sslcommerz/payment/cancel",'sslcommerzPaymentCancel')->name('sslcommerz.payment.cancel');
    Route::post("sslcommerz/payment/fail",'sslcommerzPaymentFail')->name('sslcommerz.payment.fail');
    Route::post('sslcommerz/payment/success','sslcommerzPaymentSuccess')->name('sslcommerz.payment.success');

    // Razor Pay
    Route::get('redirect/btn/checkout/{gateway}','redirectBtnPay')->name('payment.btn.pay');

    Route::get('success/response/{gateway}','successGlobal')->name('payment.global.success');
    Route::get('cancel/response/{gateway}','cancelGlobal')->name('payment.global.cancel');

    // POST Route For Unauthenticated Request
    Route::post('success/response/{gateway}', 'postSuccess')->name('payment.global.success')->withoutMiddleware(['auth','verification.guard','user.google.two.factor']);
    Route::post('cancel/response/{gateway}', 'postCancel')->name('payment.global.cancel')->withoutMiddleware(['auth','verification.guard','user.google.two.factor']);
    Route::post("global/payment/callback/{gateway}",'callback')->name('payment.callback')->withoutMiddleware(['web','auth','verification.guard','user.google.two.factor']);

    // paystack
    Route::get('paystack/callback/response','paystackCallback')->name('paystack.callback.response');

    // authorize payment
    Route::get('authorize-card-info/{identifier}','authorizeCardInfo')->name('authorize.card.info');
    Route::post('authorize-payment-submit/{identifier}','authorizePaymentSubmit')->name('authorize.payment.submit');

});
