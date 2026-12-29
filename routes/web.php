<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/orders', [OrderController::class, 'index']);

Route::get('/orders/{id}', [OrderController::class, 'show'])->whereNumber('id');

Route::get('/orders/status/{status}', [OrderController::class, 'byStatus']);

Route::get('/orders/create', [OrderController::class, 'create']);

Route::post('/orders', [OrderController::class, 'store']);

Route::get('/about', [PageController::class, 'about']);
