<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\AppSettingsController;
use App\Http\Controllers\Api\V1\PickupOrderController;
use App\Http\Controllers\Api\V1\TransactionController;
use App\Http\Controllers\Api\V1\ServiceOrderController;
use App\Http\Controllers\Api\V1\User\AddressController;
use App\Http\Controllers\Api\V1\User\ProfileController;
use App\Http\Controllers\Api\V1\DeliveryOrderController;
use App\Http\Controllers\Api\V1\User\Auth\AuthController;
use App\Http\Controllers\Api\V1\User\Auth\AuthorizationController;
use App\Http\Controllers\Api\V1\User\Auth\ForgotPasswordController;


Route::name('api.v1.')->group(function(){

    Route::get('basic/settings', [AppSettingsController::class, "basicSettings"]);
    Route::get('language', [AppSettingsController::class, "language"])->withoutMiddleware(['system.maintenance.api']);

    // User
    Route::group(['prefix' => 'user', 'as' => 'user.'], function(){
        Route::post('login', [AuthController::class, 'login']);
        Route::post('register', [AuthController::class, 'register'])->middleware('register.check');
        Route::get('dashboard', [DashboardController::class, 'dashboard']);


        Route::group(['prefix' => 'forgot/password'], function () {
            Route::post('send/otp', [ForgotPasswordController::class, 'sendCode']);
            Route::post('verify',  [ForgotPasswordController::class, 'verifyCode']);
            Route::post('resend/code',  [ForgotPasswordController::class, 'resendCode']);
            Route::post('reset', [ForgotPasswordController::class, 'resetPassword']);
        });

        Route::middleware('auth:api')->group(function (){
            Route::get('logout', [AuthorizationController::class, 'logout']);
            Route::post('email/otp/verify', [AuthorizationController::class,'verifyEmailCode']);
            Route::post('email/resend/code', [AuthorizationController::class,'emailResendCode']);
            Route::post('google-2fa/otp/verify', [AuthorizationController::class,'verify2FACode']);

            Route::middleware('checkStatusApiUser')->group(function(){

                Route::get('dashboard/cart_count', [DashboardController::class, 'cart_count']);

                // User Profile
                Route::controller(ProfileController::class)->prefix('profile')->group(function(){
                    Route::get('/', 'profile');
                    Route::post('update', 'profileUpdate')->middleware('app.mode');
                    Route::post('password/update', 'passwordUpdate')->middleware('app.mode');
                    Route::post('delete/account', 'deleteAccount')->middleware('app.mode');
                    Route::get('/google-2fa', 'google2FA');
                    Route::post('/google-2fa/status/update', 'google2FAStatusUpdate')->middleware('app.mode');

                    Route::controller(AuthorizationController::class)->prefix('kyc')->group(function(){
                        Route::get('input-fields','getKycInputFields');
                        Route::post('submit','KycSubmit');
                    });
                });

                Route::controller(AddressController::class)->group(function(){
                    Route::get('address', 'index');
                    Route::post('address/store', 'store')->middleware('app.mode');
                    Route::get('address/edit', 'edit');
                    Route::post('address/update', 'update')->middleware('app.mode');
                    Route::post('address/delete', 'delete')->middleware('app.mode');

                });

                Route::controller(ServiceOrderController::class)->group(function(){
                    Route::get('service/date-time', 'getDateTime');
                    Route::get('service/address', 'getAddress');
                    Route::post('service/address/save', 'addressSave');
                    Route::post('service/coupon/apply', 'applyCoupon');
                    Route::post('service/checkout', 'checkout');


                });

                Route::controller(PickupOrderController::class)->group(function(){
                    Route::post('pickup/save', 'pickupSave');
                    Route::get('pickup/preview', 'pickupPreview');
                    Route::post('pickup/my-address/save', 'myAddressSave');
                    Route::post('pickup/delivery-address/save', 'DeliveryAddressSave');
                    Route::post('pickup/checkout', 'checkout');

                });

                Route::controller(DeliveryOrderController::class)->group(function(){
                    Route::post('delivery/save', 'deliverySave');
                    Route::get('delivery/preview', 'deliveryPreview');
                    Route::post('delivery/my-address/save', 'myAddressSave');
                    Route::post('delivery/checkout', 'checkout');

                });

                Route::controller(TransactionController::class)->group(function(){
                    Route::get('transaction', 'transaction');
                    Route::get('order-manage', 'orderManage');
                });






            });
        });

    });





    // Vendor
    Route::group(['prefix' => 'vendors', 'as' => 'vendors.'], function(){
        Route::post('login', [AuthController::class, 'login']);
        Route::post('register', [AuthController::class, 'register']);
        Route::get('dashboard', [DashboardController::class, 'dashboard']);

        Route::group(['prefix' => 'forgot/password'], function () {
            Route::post('send/otp', [ForgotPasswordController::class, 'sendCode']);
            Route::post('verify',  [ForgotPasswordController::class, 'verifyCode']);
            Route::post('reset', [ForgotPasswordController::class, 'resetPassword']);
        });

        Route::middleware('auth:api')->group(function (){
            Route::get('logout', [AuthorizationController::class, 'logout']);
            Route::post('email/otp/verify', [AuthorizationController::class,'verifyEmailCode']);
            Route::post('email/resend/code', [AuthorizationController::class,'emailResendCode']);
            Route::post('google-2fa/otp/verify', [AuthorizationController::class,'verify2FACode']);

            Route::middleware('checkStatusApiUser')->group(function(){

                // User Profile
                Route::controller(ProfileController::class)->prefix('profile')->group(function(){
                    Route::get('/', 'profile');
                    Route::post('update', 'profileUpdate');
                    Route::post('password/update', 'passwordUpdate');
                    Route::post('delete/account', 'deleteAccount');
                    Route::get('/google-2fa', 'google2FA');
                    Route::post('/google-2fa/status/update', 'google2FAStatusUpdate');

                    Route::controller(AuthorizationController::class)->prefix('kyc')->group(function(){
                        Route::get('input-fields','getKycInputFields');
                        Route::post('submit','KycSubmit');
                    });
                });

                Route::controller(AddressController::class)->group(function(){
                    Route::get('address', 'index');
                    Route::post('address/store', 'store');
                    Route::get('address/edit', 'edit');
                    Route::post('address/update', 'update');
                    Route::post('address/delete', 'delete');

                });

            });
        });








    });



});
