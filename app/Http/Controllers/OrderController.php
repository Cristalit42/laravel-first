<?php

namespace App\Http\Controllers;

class OrderController extends Controller
{


    public function index()
    {
        $orders = $this->getOrders();
        $ordersSum = array_sum(array_column($orders, 'price'));

        return view('orders.index', compact('orders', 'ordersSum'));
    }

    public function show($id)
    {
        $order = collect($this->getOrders())->firstWhere('id', $id);

        if (!$order) {
            abort(404);
        }

        return view('orders.show', compact('order'));
    }

    private function getOrders(): array
    {
        return [
            ['client' => 'ДИСЕНТ', 'price' => 15000, 'status' => 'В работе', 'id' => 1],
            ['client' => 'Марди Гра', 'price' => 8000, 'status' => 'Готов', 'id' => 2],
            ['client' => 'Завод 24', 'price' => 12000, 'status' => 'Не приступал', 'id' => 3],
        ];
    }
}
