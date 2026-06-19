<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\SecurityController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\MyAddressController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\TransactionController;
use App\Http\Controllers\User\SupportTicketController;

Route::prefix("user")->name("user.")->group(function(){
    Route::controller(DashboardController::class)->group(function(){
        Route::get('dashboard','index')->name('dashboard');
        Route::get('my-address','myAddress')->name('myAddress');
        Route::get('two-factor','twoFactor')->name('twoFactor');
        Route::post('logout','logout')->name('logout');
        Route::delete('delete/account','deleteAccount')->name('delete.account')->middleware('app.mode');
    });

    Route::controller(ProfileController::class)->prefix("profile")->name("profile.")->group(function(){
        Route::get('/','index')->name('index');
        Route::put('password/update','passwordUpdate')->name('password.update')->middleware('app.mode');
        Route::put('update','update')->name('update')->middleware('app.mode');
    });

    Route::controller(SupportTicketController::class)->prefix("prefix")->name("support.ticket.")->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store')->middleware('app.mode');
        Route::get('conversation/{encrypt_id}','conversation')->name('conversation');
        Route::post('message/send','messageSend')->name('message.send');
    });

    Route::controller(TransactionController::class)->prefix("transaction")->name("transaction.")->group(function(){
        Route::get('/','transaction')->name('index');
        Route::post('search','search')->name('search');
        Route::get('service/order/status','serviceOrderStatus')->name('service.order.status');
        Route::get('service/order/manage/{id}','serviceOrderManage')->name('service.order.manage');
    });

    Route::controller(OrderController::class)->prefix("order")->name("order.")->group(function(){
        Route::get('pickup','pickup')->name('pickup');
        Route::get('delivery','delivery')->name('delivery');
    });

    Route::controller(MyAddressController::class)->group(function(){
        Route::get('my-address', 'index')->name('my.address');
        Route::post('my-address/store', 'store')->name('my.address.store')->middleware('app.mode');
        Route::post('my-address/edit', 'edit')->name('my.address.edit');
        Route::put('my-address/update', 'update')->name('my.address.update')->middleware('app.mode');
        Route::delete('my-address/delete', 'delete')->name('my.address.delete')->middleware('app.mode');
    });

   Route::controller(SecurityController::class)->prefix("security")->name('security.')->group(function(){
        Route::get('google/2fa','google2FA')->name('google.2fa');
        Route::post('google/2fa/status/update','google2FAStatusUpdate')->name('google.2fa.status.update')->middleware('app.mode');
    });

});


