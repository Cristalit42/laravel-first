<x-layout>
    <x-slot:title>Заказы</x-slot:title>
    <h1>Мои заказы</h1>

    <ul>

        @forelse ($orders as $order)
            <li>
                <a href="/orders/{{ $order->id }}">
                    {{ $order->client }}
                </a>
                -
                <x-price :amount="$order->price" />

                <x-order-status :status="$order->status" />
            </li>

        @empty
            <li>Заказов пока нет</li>
        @endforelse
    </ul>

    <a href="/orders/create">Создать заказ</a>
    <p>Сумма заказов: <x-price :amount="$ordersSum" /></p>
</x-layout>
