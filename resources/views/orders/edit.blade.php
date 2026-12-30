<x-layout>
    <x-slot:title>Редактирование заказа</x-slot:title>

    <h1>Редактирование заказа</h1>

    <form method="POST" action="/orders/{{ $order->id }}">
        @csrf
        @method('PATCH')

        <x-order-form-fields :order="$order" />

        <button type="submit">Обновить</button>
    </form>

    <form method="POST" action="/orders/{{ $order->id }}">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Удалить заказ?')">Удалить</button>
    </form>

</x-layout>
