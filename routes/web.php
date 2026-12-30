<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/orders', [OrderController::class, 'index']);

Route::get('/orders/{order}', [OrderController::class, 'show'])->whereNumber('order');

Route::get('/orders/status/{status}', [OrderController::class, 'byStatus']);

Route::get('/orders/create', [OrderController::class, 'create']);

Route::post('/orders', [OrderController::class, 'store']);

Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->whereNumber('order');

Route::patch('/orders/{order}', [OrderController::class, 'update'])->whereNumber('order');

Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->whereNumber('order');



Route::get('/about', [PageController::class, 'about']);
