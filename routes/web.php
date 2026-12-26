<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/orders', function () {
    $orders = [
        ['client' => 'ДИСЕНТ', 'price' => 15000, 'status' => 'В работе'],
        ['client' => 'Марди Гра', 'price' => 8000, 'status' => 'Готов'],
        ['client' => 'Завод 24', 'price' => 12000, 'status' => 'Не приступал'],
    ];

    $ordersSum = array_sum(array_column($orders, 'price'));

    return view('orders', compact('orders', 'ordersSum'));
});


Route::get('/about', function () {

    return view('about');
});
