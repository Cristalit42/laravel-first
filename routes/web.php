<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ClientController;

Route::get('/', function () {
    return view('welcome');
});

// ===Order=== //
Route::get('/orders', [OrderController::class, 'index']);
Route::get('/orders/{order}', [OrderController::class, 'show'])->whereNumber('order');
Route::get('/orders/status/{status}', [OrderController::class, 'byStatus']);
Route::get('/orders/create', [OrderController::class, 'create']);
Route::post('/orders', [OrderController::class, 'store']);
Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->whereNumber('order');
Route::patch('/orders/{order}', [OrderController::class, 'update'])->whereNumber('order');
Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->whereNumber('order');
// ===Order=== //

// ===Client=== //
Route::get('/clients', [ClientController::class, 'index']);
Route::get('/clients/{client}', [ClientController::class, 'show'])->whereNumber('client');
Route::get('/clients/create', [ClientController::class, 'create']);
Route::post('/clients', [ClientController::class, 'store']);
Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])->whereNumber('client');
Route::patch('/clients/{client}', [ClientController::class, 'update'])->whereNumber('client');
Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->whereNumber('client');
// ===Client=== //


Route::get('/about', [PageController::class, 'about']);
