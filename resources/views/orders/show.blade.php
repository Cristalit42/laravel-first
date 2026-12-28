<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Заказ {{ $order['id'] }}</title>
</head>

<body>

    <h1>Заказ {{ $order['id'] }}</h1>

    <h2>Клиент {{ $order['client'] }}</h2>
    <h2>Цена {{ $order['price'] }}</h2>

    @php
        $colors = [
            'Готов' => 'green',
            'В работе' => 'rgb(28, 86, 211)',
            'Не приступал' => 'red',
        ];
    @endphp

    <h2 style="color: {{ $colors[$order['status']] ?? 'gray' }}">
        Статус {{ $order['status'] }}
    </h2>
</body>

</html>
