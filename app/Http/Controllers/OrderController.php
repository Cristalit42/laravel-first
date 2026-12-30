<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Http\Requests\OrderRequest;

class OrderController extends Controller
{


    public function index()
    {
        $orders = Order::latest()->get();
        $ordersSum = Order::sum('price');

        return view('orders.index', compact('orders', 'ordersSum'));
    }

    public function show(Order $order)
    {
        return view('orders.show', compact('order'));
    }

    public function byStatus($status)
    {
        $allowed = ['Готов', 'В работе', 'Не приступал'];

        if (!in_array($status, $allowed)) {
            abort(404);
        }

        $orders = Order::where('status', $status)->latest()->get();
        $ordersSum = $orders->sum('price');

        return view('orders.index', compact('orders', 'ordersSum'));
    }

    public function create()
    {
        return view('orders.create');
    }

    public function store(OrderRequest $request)
    {
        $order = Order::create($request->validated());

        return redirect('/orders/' . $order->id)->with('success', 'Заказ создан');
    }

    public function edit(Order $order)
    {
        return view('orders.edit', compact('order'));
    }

    public function update(OrderRequest $request, Order $order)
    {
        $order->update($request->validated());

        return redirect('/orders/' . $order->id)->with('success', 'Заказ обновлен');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect('/orders')->with('success', 'Заказ удален');
    }
}
