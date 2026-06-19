<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AppSettingsController;
use App\Http\Controllers\Api\V1\TransactionController;
use App\Http\Controllers\Api\V1\Vendor\VendorController;
use App\Http\Controllers\Api\V1\Vendor\ProfileController;
use App\Http\Controllers\Api\V1\Vendor\ServiceController;
use App\Http\Controllers\Api\V1\Vendor\MoneyOutController;
use App\Http\Controllers\Api\V1\Vendor\Auth\AuthController;
use App\Http\Controllers\Api\V1\Vendor\ServiceOrderController;
use App\Http\Controllers\Api\V1\Vendor\ServiceScheduleController;
use App\Http\Controllers\Api\V1\Vendor\Auth\AuthorizationController;
use App\Http\Controllers\Api\V1\Vendor\Auth\ForgotPasswordController;

Route::name('api.v1.')->group(function(){

    Route::get('basic/settings', [AppSettingsController::class, "basicSettings"]);
    Route::get('language', [AppSettingsController::class, "language"])->withoutMiddleware(['system.maintenance.api']);

    // User
    Route::group(['prefix' => 'vendors', 'as' => 'vendors.'], function(){
        Route::post('login', [AuthController::class, 'login']);
        Route::post('register', [AuthController::class, 'register'])->middleware('register.check');
        // Route::get('dashboard', [DashboardController::class, 'dashboard']);


        Route::group(['prefix' => 'forgot/password'], function () {
            Route::post('send/otp', [ForgotPasswordController::class, 'sendCode']);
            Route::post('verify',  [ForgotPasswordController::class, 'verifyCode']);
            Route::post('resend/code',  [ForgotPasswordController::class, 'resendCode']);
            Route::post('reset', [ForgotPasswordController::class, 'resetPassword']);
        });

        Route::middleware('vendor.api')->group(function (){
            Route::get('logout', [AuthorizationController::class, 'logout']);
            Route::get('kyc', [AuthorizationController::class,'getKycInputFields']);
            Route::post('kyc/submit', [AuthorizationController::class,'kycSubmit']);
            Route::post('email/otp/verify', [AuthorizationController::class,'verifyEmailCode']);
            Route::post('email/resend/code', [AuthorizationController::class,'emailResendCode']);
            Route::post('google-2fa/otp/verify', [AuthorizationController::class,'verify2FACode']);


            Route::middleware('checkStatusApiUser')->group(function(){
                Route::get('dashboard', [VendorController::class, 'dashboard']);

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


                Route::controller(ServiceOrderController::class)->group(function(){
                    Route::get('order/list', 'orderList');
                    Route::post('order/view', 'orderView');
                    Route::put('order/approved', 'approved');
                    Route::post('order/rejected', 'rejected');
                    Route::post('order/complete', 'complete');
                    Route::get('order/print', 'exportPDF');

                });

                Route::controller(ServiceController::class)->group(function(){
                    Route::get('service/list', 'serviceList');
                    Route::get('service/preview', 'servicePreview');
                    Route::post('service/store', 'store');
                    Route::get('service/edit', 'edit');
                    Route::post('service/update', 'update');
                    Route::post('service/delete', 'delete');

                });

                Route::controller(ServiceScheduleController::class)->prefix('service')->group(function(){
                    Route::post('schedule/date/update', 'dateUpdate');
                    Route::get('schedule/date/number', 'dateScheduleNumber');
                    Route::get('schedule/list', 'ScheduleList');
                    Route::post('schedule/store', 'store');
                    Route::get('schedule/edit', 'edit');
                    Route::post('schedule/update', 'update');
                    Route::get('schedule/delete', 'delete');

                });



                Route::controller(TransactionController::class)->group(function(){
                    Route::get('transaction', 'transaction');
                    Route::get('order-manage', 'orderManage');
                });


                //Withdraw Money
                Route::controller(MoneyOutController::class)->prefix('money-out')->group(function(){
                    Route::get('info','moneyOutInfo');
                    Route::post('insert','moneyOutInsert');
                    Route::post('manual/confirmed','moneyOutConfirmed')->name('money.out.manual.confirmed');
                });



            });
        });

    });


});
