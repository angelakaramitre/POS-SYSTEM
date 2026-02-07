<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TableController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\OrderCheckoutController;
use App\Http\Controllers\PinLoginController;
use App\Http\Middleware\Authenticate;


/*
|--------------------------------------------------------------------------
| Public routes (NO login needed)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [PinLoginController::class, 'showForm'])
    ->name('pin.login');

Route::post('/login', [PinLoginController::class, 'login'])
    ->name('pin.login.submit');

/*
|--------------------------------------------------------------------------
| Protected POS routes (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/ 

Route::middleware([Authenticate::class])->group(function () {

    Route::post('/logout', [PinLoginController::class, 'logout'])
        ->name('pin.logout');

    // Tables
    Route::get('/tables', [TableController::class, 'index'])
        ->name('tables.index');

    Route::get('/tables/{table}', [TableController::class, 'show'])
        ->name('tables.show');

    // Orders
    Route::post('/order/add', [OrderController::class, 'add']);

    Route::post('/order/{order}/add-item', [OrderItemController::class, 'store'])
        ->name('order.addItem');

    Route::post('/orders/{order}/checkout', [OrderCheckoutController::class, 'store'])
        ->name('orders.checkout');

    Route::get('/orders/history', [OrderController::class, 'history'])
        ->name('orders.history');

    Route::post('/orders/{order}/reopen', [OrderController::class, 'reopen'])
        ->name('orders.reopen');

    // Order items
    Route::post('/order-item/{item}/increase', [OrderItemController::class, 'increase'])
        ->name('order-item.increase');

    Route::post('/order-item/{item}/decrease', [OrderItemController::class, 'decrease'])
        ->name('order-item.decrease');

    Route::post('/order-item/{item}/update-quantity', [OrderItemController::class, 'updateQuantity'])
        ->name('order-item.updateQuantity');
});
