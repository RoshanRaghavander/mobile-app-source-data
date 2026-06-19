<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\InboxController;
use App\Http\Controllers\RideController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\LangController;
use App\Http\Controllers\CmsController;
use App\Http\Controllers\NotificationAndMailController;
use App\Http\Controllers\WalletTopUpController;

use App\Http\Middleware\RedirectIfNotAuthenticated;

Route::get('lang/change', [LangController::class, 'change'])->name('changeLang');
Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('socialsignup', [App\Http\Controllers\Auth\LoginController::class, 'socialsignup'])->name('socialsignup');
Route::post('store-firebase-service', [HomeController::class,'storeFirebaseService'])->name('store-firebase-service');

// Routes requiring custom authentication middleware
Route::middleware(RedirectIfNotAuthenticated::class)->group(function () {
    Route::get('/inbox', [InboxController::class, 'index'])->name('inbox.index');

    // Ride & Wallet
    Route::get('/ride', [RideController::class, 'index'])->name('ride.index');
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');

    // Profile
    Route::get('/profile', [UserController::class, 'index'])->name('user.index');
    Route::post('/profile/update', [UserController::class, 'update'])->name('user.update');
    Route::post('/profile/password', [UserController::class, 'updatePassword'])->name('user.update-password');

    // Ride Details
    Route::get('/rides/{id}', [RideController::class, 'show'])->name('rides.show');
    Route::get('/ride-details/booked/{id}', [RideController::class, 'bookedRideDetails'])->name('ride.bookedRideDetails');
    Route::get('/ride-details/cancelled/{id}', [RideController::class, 'cancelledRideDetails'])->name('ride.cancelledRideDetails');
    Route::get('/ride-details/published/{id}', [RideController::class, 'publishedRideDetails'])->name('ride.publishedRideDetails');

    // Ride Booking
    Route::post('/rides/{ride}/book', [RideController::class, 'book'])->name('rides.book');

    Route::post('wallet-topup-processing', [WalletTopUpController::class, 'walletTopupProcessing'])->name('wallet.processing');
    Route::get('pay-wallet-topup', [WalletTopUpController::class, 'proccesstopay'])->name('wallet.pay');
    Route::get('wallet-topup-success', [WalletTopUpController::class, 'success'])->name('wallet.success');
    Route::post('wallet-topup-razorpaypayment', [WalletTopUpController::class, 'razorpaypayment'])->name('wallet.razorpaypayment');
    Route::post('wallet-topup-stripepayment', [WalletTopUpController::class, 'processStripePayment'])->name('wallet.stripepayment');
    Route::post('wallet-topup-paypalpayment', [WalletTopUpController::class, 'processPaypalPayment'])->name('wallet.paypalpayment');
    
   Route::get('wallet-notify', [WalletTopUpController::class, 'notify'])->name('wallet-notify');
   Route::get('wallet/phonepepay', [WalletTopUpController::class, 'phonepepay'])->name('wallet.phonepepay');
   Route::post('wallet/paymongo', [WalletTopUpController::class, 'processPayMongoPayment'])->name('wallet.paymongo');

   Route::get('/wallet/mtnmomo', [WalletTopUpController::class, 'mtnmomo'])
        ->name('wallet.mtnmomo');
    Route::post('/wallet/mtnmomo/request', [WalletTopUpController::class, 'mtnmomoRequestPayment'])
        ->name('wallet.mtnmomo.request');
    Route::post('/wallet/mtnmomo/check', [WalletTopUpController::class, 'mtnmomoCheckStatus'])
        ->name('wallet.mtnmomo.check');

    Route::post('payment-processing', [App\Http\Controllers\RidePaymentController::class, 'paymentProcessing'])->name('payment.processing');
    Route::get('pay-orderpayment', [App\Http\Controllers\RidePaymentController::class, 'proccesstopay'])->name('orderpayment.pay');
    Route::get('orderpayment-success', [App\Http\Controllers\RidePaymentController::class, 'success'])->name('orderpayment.success');
    Route::post('orderpayment-razorpaypayment', [App\Http\Controllers\RidePaymentController::class, 'razorpaypayment'])->name('orderpayment.razorpaypayment');
    Route::post('orderpayment-stripepayment', [App\Http\Controllers\RidePaymentController::class, 'processStripePayment'])->name('orderpayment.stripepayment');
    Route::post('orderpayment-paypalpayment', [App\Http\Controllers\RidePaymentController::class, 'processPaypalPayment'])->name('orderpayment.paypalpayment');
    Route::get('orderpayment-notify', [App\Http\Controllers\RidePaymentController::class, 'notify'])->name('orderpayment-notify');

    Route::get('ride/mtnmomo', [App\Http\Controllers\RidePaymentController::class, 'mtnmomo'])->name('payment.mtnmomo');
    Route::post('ride/mtnmomo/request', [App\Http\Controllers\RidePaymentController::class, 'mtnmomoRequestPayment'])->name('payment.mtnmomo.request');
    Route::post('ride/mtnmomo/check', [App\Http\Controllers\RidePaymentController::class, 'mtnmomoCheckStatus'])->name('payment.mtnmomo.check');

    // Payment APIs
    Route::prefix('api')->group(function () {
        // Stripe
        Route::post('/stripe/webhook', [PaymentController::class, 'stripeWebhook'])->name('payment.stripe.webhook');
        Route::post('/stripe/create-payment-intent', [PaymentController::class, 'createStripePaymentIntent']);
        // PayPal
        Route::post('/paypal/callback', [PaymentController::class, 'paypalCallback'])->name('payment.paypal.callback');
        // PayTM
        Route::post('/paytm/callback', [PaymentController::class, 'paytmCallback'])->name('payment.paytm.callback');
        // Xendit
        Route::post('/xendit/callback', [PaymentController::class, 'xenditCallback'])->name('payment.xendit.callback');
        // MercadoPago
        Route::post('/mercadopago/callback', [PaymentController::class, 'mercadopagoCallback'])->name('payment.mercadopago.callback');
        // OrangePay
        Route::post('/orangepay/callback', [PaymentController::class, 'orangepayCallback'])->name('payment.orangepay.callback');
        // PayFast
        Route::post('/payfast/notify', [PaymentController::class, 'payfastNotify'])->name('payment.payfast.notify');
        // Paystack
        Route::post('/paystack/callback', [PaymentController::class, 'paystackCallback'])->name('payment.paystack.callback');
        // Flutterwave
        Route::post('/flutterwave/callback', [PaymentController::class, 'flutterwaveCallback'])->name('payment.flutterwave.callback');
        // Razorpay
        Route::post('/razorpay/callback', [PaymentController::class, 'razorpayCallback'])->name('payment.razorpay.callback');
        // Midtrans
        Route::post('/midtrans/callback', [PaymentController::class, 'midtransCallback'])->name('payment.midtrans.callback');
    });
   
    Route::post('/sendnotification', [NotificationAndMailController::class, 'sendnotification'])->name('sendnotification');
});

Route::get('page/{slug}', [CmsController::class, 'index'])->name('page');
Route::get('privacy', [CmsController::class, 'privacypolicy'])->name('privacy');
Route::get('terms', [CmsController::class, 'termsofuse'])->name('terms');

Route::get('/landing', function () {
    return view('landing');
})->name('landing');

Route::post('/firebase-save', [\App\Http\Controllers\Auth\RegisterController::class, 'saveFirebaseUser'])->name('firebase.save');
Route::post('/firebase.login', [\App\Http\Controllers\Auth\LoginController::class, 'firebaseLogin'])->name('firebase.login');

require __DIR__.'/auth.php';
