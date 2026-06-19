<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Vendor\ProfileController;
use App\Http\Controllers\Vendor\ServiceController;
use App\Http\Controllers\Vendor\SecurityController;
use App\Http\Controllers\Vendor\DashboardController;
use App\Http\Controllers\Vendor\ServiceOrderController;
use App\Http\Controllers\Vendor\AuthorizationController;
use App\Http\Controllers\Vendor\MoneyOutController;
use App\Http\Controllers\Vendor\SupportTicketController;
use App\Http\Controllers\Vendor\ServiceScheduleController;



Route::prefix("vendors")->name("vendors.")->group(function(){
    Route::controller(DashboardController::class)->group(function(){
        Route::get('dashboard','index')->name('dashboard');
        Route::post('logout','logout')->name('logout');
        Route::get('twoFactor','twoFactor')->name('twoFactor');
        Route::get('pickup-order','pickupOrder')->name('pickup-order');
        Route::delete('delete/account','deleteAccount')->name('delete.account')->middleware('app.mode');

    });

    Route::controller(ProfileController::class)->prefix("profile")->name("profile.")->group(function(){
        Route::get('/','index')->name('index');
        Route::put('password/update','passwordUpdate')->name('password.update')->middleware('app.mode');
        Route::put('update','update')->name('update')->middleware('app.mode')->middleware('app.mode');
    });

    Route::controller(SupportTicketController::class)->prefix("support-ticket")->name("support.ticket.")->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store');
        Route::get('conversation/{encrypt_id}','conversation')->name('conversation');
        Route::post('message/send','messageSend')->name('message.send');
    });

    // Service schedule
    Route::controller(ServiceScheduleController::class)->prefix('service-schedule')->name('service.schedule.')->group(function () {
        Route::get('index', 'index')->name('index');
        Route::post('date/update', 'dateUpdate')->name('date.update')->middleware('app.mode');
        Route::post('time/store', 'timeStore')->name('time.store');
        Route::post('time/edit', 'timeEdit')->name('time.edit');
        Route::put('time/update', 'timeUpdate')->name('time.update')->middleware('app.mode');
        Route::delete('time/delete','timeDelete')->name('time.delete')->middleware('app.mode');
    });

    Route::controller(ServiceOrderController::class)->prefix("service-order")->name("service.order.")->middleware('kycVerificationGuard')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('search','search')->name('search');
        Route::put('approved', 'approved')->name('approved');
        Route::put('rejected', 'rejected')->name('rejected')->middleware('app.mode');
        Route::get('complete/{id}', 'complete')->name('complete')->middleware('app.mode');
        Route::get('view/{id}', 'serviceView')->name('view');
        Route::get('export/pdf/{trx_id}','exportPDF')->name('export.pdf');

    });

   Route::controller(ServiceController::class)->prefix("service")->name("service.")->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('city-get', 'cityGet')->name('city-get');
        Route::post('category-get', 'categoryGet')->name('category-get');
        Route::post('store', 'store')->name('store');
        Route::get('edit/{id}', 'edit')->name('edit');
        Route::put('update','update')->name('update')->middleware('app.mode');
        Route::delete('delete','delete')->name('delete')->middleware('app.mode');
    });

    //withdraw money
    Route::controller(MoneyOutController::class)->prefix('money-out')->name('money.out.')->middleware('kycVerificationGuard','app.mode')->group(function(){
        Route::get('/','index')->name('index');
        Route::post('insert','paymentInsert')->name('insert');
        Route::get('preview/{identifier}','preview')->name('preview');
        Route::post('confirm/{identifier}','confirmMoneyOut')->name('confirm');

        Route::get('logs','moneyOutLogs')->name('logs');
        Route::post('search','search')->name('search');

        //check bank validation
        Route::post('check/flutterwave/bank','checkBanks')->name('check.flutterwave.bank');
        //automatic withdraw confirmed
        Route::post('automatic/confirmed','confirmMoneyOutAutomatic')->name('confirm.automatic');

    });



     //kyc
     Route::controller(AuthorizationController::class)->prefix("authorize")->name('authorize.')->group(function(){
        Route::get('kyc','showKycFrom')->name('kyc');
        Route::post('kyc/submit','kycSubmit')->name('kyc.submit');
    });

    Route::controller(SecurityController::class)->prefix("security")->name('security.')->group(function(){
        Route::get('google/2fa','google2FA')->name('google.2fa');
        Route::post('google/2fa/status/update','google2FAStatusUpdate')->name('google.2fa.status.update')->middleware('app.mode');
    });



});



