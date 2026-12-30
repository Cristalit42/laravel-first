<x-layout>
    <x-slot:title>Новый заказ</x-slot:title>

    <h1>Новый заказ</h1>

    <form method="POST" action="/orders">
        @csrf

        <x-order-form-fields />

        <button type="submit">Создать</button>
    </form>



</x-layout>
