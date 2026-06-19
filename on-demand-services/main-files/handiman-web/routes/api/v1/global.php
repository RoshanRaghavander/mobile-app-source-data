<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\GlobalController;
use App\Http\Controllers\Api\V1\AppSettingsController;
use App\Http\Controllers\Api\V1\PickupOrderController;
use App\Http\Controllers\Api\V1\ServiceOrderController;
use App\Http\Controllers\Api\V1\DeliveryOrderController;



Route::get('global/index', [GlobalController::class, 'index']);

Route::controller(ServiceOrderController::class)->group(function(){
    Route::get('services', 'services');
    Route::get('service/details', 'serviceDetails');

});

// Route::get('global/index', [PickupOrderController::class, 'pickup']);

Route::controller(ServiceOrderController::class)->prefix('service')->middleware("auth:api")->group(function(){
    // Stripe
    Route::get('api.stripe/payment/success/{trx}','stripePaymentSuccess')->withoutMiddleware(['auth:api'])->name('api.service.order.stripe.payment.success');
    Route::get('api.stripe/payment/cancel/{trx}','stripePaymentCancel')->withoutMiddleware(['auth:api'])->name('api.service.order.stripe.payment.cancel');
    // Paypal
    Route::get('api/paypal/payment/success/{trx}','paypalPaymentSuccess')->withoutMiddleware(['auth:api'])->name('api.service.order.paypal.payment.success');
    Route::get('api/paypal/payment/cancel/{trx}','paypalPaymentCancel')->withoutMiddleware(['auth:api'])->name('api.service.order.paypal.payment.cancel');

    //flutterWave
    Route::get('api/flutterWave/payment/success/{trx}','flutterWavePaymentSuccess')->withoutMiddleware(['auth:api'])->name('api.service.order.flutterWave.payment.success');

    // SSL commerz
    Route::post("api/sslcommerz/payment/cancel",'sslcommerzPaymentCancel')->withoutMiddleware(['auth:api'])->name('api.service.order.sslcommerz.payment.cancel');
    Route::post("api/sslcommerz/payment/fails",'sslcommerzPaymentFails')->withoutMiddleware(['auth:api'])->name('api.service.order.sslcommerz.payment.fails');
    Route::post('api/sslcommerz/payment/success','sslcommerzPaymentSuccess')->withoutMiddleware(['auth:api'])->name('api.service.order.sslcommerz.payment.success');

    // RazorPay
    Route::get('redirect/btn/checkout/{gateway}','redirectBtnPay')->name('api.service.payment.btn.pay')->withoutMiddleware(['auth:api','auth','verification.guard','user.google.two.factor']);

    Route::get('success/response/{gateway}','successGlobal')->name('api.service.order.payment.global.success')->withoutMiddleware(['auth:api','auth','verification.guard','user.google.two.factor']);
    Route::get('cancel/response/{gateway}','cancelGlobal')->name('api.service.order.payment.global.cancel')->withoutMiddleware(['auth:api','auth','verification.guard','user.google.two.factor']);

    // POST Route For Unauthenticated Request
    Route::post('success/response/{gateway}', 'postSuccess')->name('api.service.order.payment.global.success')->withoutMiddleware(['auth:api','auth','verification.guard','user.google.two.factor']);
    Route::post('cancel/response/{gateway}', 'postCancel')->name('api.service.order.payment.global.cancel')->withoutMiddleware(['auth:api','auth','verification.guard','user.google.two.factor']);

    // paystack
    Route::get('paystack/callback/response','paystackCallback')->name('api.service.order.paystack.callback.response')->withoutMiddleware(['auth:api','auth.api','CheckStatusApiUser','verification.guard.api','user.google.two.factor.api']);

    Route::post('authorize-payment-submit','authorizePaymentSubmit')->withoutMiddleware(['auth:api'])->name('api.service.order.authorize.payment.submit');

});

Route::controller(PickupOrderController::class)->prefix('pickup')->group(function(){
    // Stripe
    Route::get('api/stripe/payment/success/{trx}','stripePaymentSuccess')->withoutMiddleware(['auth:api'])->name('api.pickup.order.stripe.payment.success');
    Route::get('api/stripe/payment/cancel/{trx}','stripePaymentCancel')->withoutMiddleware(['auth:api'])->name('api.pickup.order.stripe.payment.cancel');
    // Paypal
    Route::get('api/paypal/payment/success/{trx}','paypalPaymentSuccess')->withoutMiddleware(['auth:api'])->name('api.pickup.order.paypal.payment.success');
    Route::get('api/paypal/payment/cancel/{trx}','paypalPaymentCancel')->withoutMiddleware(['auth:api'])->name('api.pickup.order.paypal.payment.cancel');

    //flutterWave
    Route::get('api/flutterWave/payment/success/{trx}','flutterWavePaymentSuccess')->withoutMiddleware(['auth:api'])->name('api.pickup.order.flutterWave.payment.success');

    // SSL commerz
    Route::post("api/sslcommerz/payment/cancel",'sslcommerzPaymentCancel')->withoutMiddleware(['auth:api'])->name('api.pickup.order.sslcommerz.payment.cancel');
    Route::post("api/sslcommerz/payment/fails",'sslcommerzPaymentFails')->withoutMiddleware(['auth:api'])->name('api.pickup.order.sslcommerz.payment.fails');
    Route::post('api/sslcommerz/payment/success','sslcommerzPaymentSuccess')->withoutMiddleware(['auth:api'])->name('api.pickup.order.sslcommerz.payment.success');

    // RazorPay
    Route::get('redirect/btn/checkout/{gateway}','redirectBtnPay')->name('api.pickup.payment.btn.pay')->withoutMiddleware(['auth:api','auth','verification.guard','user.google.two.factor']);

    Route::get('success/response/{gateway}','successGlobal')->name('api.pickup.order.payment.global.success')->withoutMiddleware(['auth:api','auth','verification.guard','user.google.two.factor']);
    Route::get('cancel/response/{gateway}','cancelGlobal')->name('api.pickup.order.payment.global.cancel')->withoutMiddleware(['auth:api','auth','verification.guard','user.google.two.factor']);

    // POST Route For Unauthenticated Request
    Route::post('success/response/{gateway}', 'postSuccess')->name('api.pickup.order.payment.global.success')->withoutMiddleware(['auth:api','auth','verification.guard','user.google.two.factor']);
    Route::post('cancel/response/{gateway}', 'postCancel')->name('api.pickup.order.payment.global.cancel')->withoutMiddleware(['auth:api','auth','verification.guard','user.google.two.factor']);

    // paystack
    Route::get('paystack/callback/response','paystackCallback')->name('api.pickup.order.paystack.callback.response')->withoutMiddleware(['auth:api','auth.api','CheckStatusApiUser','verification.guard.api','user.google.two.factor.api']);

    Route::post('authorize-payment-submit','authorizePaymentSubmit')->withoutMiddleware(['auth:api'])->name('api.pickup.order.authorize.payment.submit');

});

Route::controller(DeliveryOrderController::class)->prefix('delivery')->group(function(){
    // Stripe
    Route::get('api.stripe/payment/success/{trx}','stripePaymentSuccess')->withoutMiddleware(['auth:api'])->name('api.delivery.order.stripe.payment.success');
    Route::get('api.stripe/payment/cancel/{trx}','stripePaymentCancel')->withoutMiddleware(['auth:api'])->name('api.delivery.order.stripe.payment.cancel');
    // Paypal
    Route::get('api/paypal/payment/success/{trx}','paypalPaymentSuccess')->withoutMiddleware(['auth:api'])->name('api.delivery.order.paypal.payment.success');
    Route::get('api/paypal/payment/cancel/{trx}','paypalPaymentCancel')->withoutMiddleware(['auth:api'])->name('api.delivery.order.paypal.payment.cancel');

    //flutterWave
    Route::get('api/flutterWave/payment/success/{trx}','flutterWavePaymentSuccess')->withoutMiddleware(['auth:api'])->name('api.delivery.order.flutterWave.payment.success');

    // SSL commerz
    Route::post("api/sslcommerz/payment/cancel",'sslcommerzPaymentCancel')->withoutMiddleware(['auth:api'])->name('api.delivery.order.sslcommerz.payment.cancel');
    Route::post("api/sslcommerz/payment/fails",'sslcommerzPaymentFails')->withoutMiddleware(['auth:api'])->name('api.delivery.order.sslcommerz.payment.fails');
    Route::post('api/sslcommerz/payment/success','sslcommerzPaymentSuccess')->withoutMiddleware(['auth:api'])->name('api.delivery.order.sslcommerz.payment.success');

    // RazorPay
    Route::get('redirect/btn/checkout/{gateway}','redirectBtnPay')->name('api.delivery.payment.btn.pay')->withoutMiddleware(['auth:api','auth','verification.guard','user.google.two.factor']);

    Route::get('success/response/{gateway}','successGlobal')->name('api.delivery.order.payment.global.success')->withoutMiddleware(['auth:api','auth','verification.guard','user.google.two.factor']);
    Route::get('cancel/response/{gateway}','cancelGlobal')->name('api.delivery.order.payment.global.cancel')->withoutMiddleware(['auth:api','auth','verification.guard','user.google.two.factor']);

    // POST Route For Unauthenticated Request
    Route::post('success/response/{gateway}', 'postSuccess')->name('api.delivery.order.payment.global.success')->withoutMiddleware(['auth:api','auth','verification.guard','user.google.two.factor']);
    Route::post('cancel/response/{gateway}', 'postCancel')->name('api.delivery.order.payment.global.cancel')->withoutMiddleware(['auth:api','auth','verification.guard','user.google.two.factor']);

    // paystack
    Route::get('paystack/callback/response','paystackCallback')->name('api.delivery.order.paystack.callback.response')->withoutMiddleware(['auth:api','auth.api','CheckStatusApiUser','verification.guard.api','user.google.two.factor.api']);

    Route::post('authorize-payment-submit','authorizePaymentSubmit')->withoutMiddleware(['auth:api'])->name('api.delivery.order.authorize.payment.submit');
});


Route::controller(GlobalController::class)->prefix('service')->group(function(){
    Route::post('review', 'serviceReviewSave')->middleware('auth:api');
    Route::get('search-get', 'searchGet');
    Route::get('search', 'search');
});



// Route::get('basic/settings', [AppSettingsController::class, "basicSettings"]);
// Route::get('language', [AppSettingsController::class, "language"]);

// Route::prefix('')->group(function(){
//     Route::get('basic/settings', [AppSettingsController::class, "basicSettings"]);
//     Route::get('language', [AppSettingsController::class, "language"]);
// });
