<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{


    public function index()
    {
        $orders = Order::latest()->get();
        $ordersSum = Order::sum('price');

        return view('orders.index', compact('orders', 'ordersSum'));
    }

    public function show($id)
    {
        $order = Order::findOrFail($id);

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

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'client' => 'required|string|max:255',
                'price' => 'required|integer|min:1',
                'status' => 'required|in:Не приступал,В работе,Готов',
            ],
            [],
            [
                'client' => 'клиент',
                'price' => 'цена',
                'status' => 'статус',
            ]
        );

        $order = Order::create($validated);

        return redirect('/orders/' . $order->id)->with('success', 'Заказ создан');
    }
}
