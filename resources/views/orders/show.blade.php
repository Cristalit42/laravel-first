<x-layout>
    <x-slot:title>Заказ {{ $order['id'] }}</x-slot:title>


    <h1>Заказ {{ $order->id }}</h1>

    <h2>Клиент {{ $order->client }}</h2>
    <h2>Цена <x-price :amount="$order->price" /></h2>


    <h2>
        Статус <x-order-status :status="$order->status" />
    </h2>

    <h2>
        Заказ создан: {{ $order->created_at->format('d.m.Y') }}
    </h2>
</x-layout>
