<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Заказы</title>
</head>

<body>
    <h1>Мои заказы</h1>

    <ul>
        @php
            $colors = [
                'Готов' => 'green',
                'В работе' => 'rgb(28, 86, 211)',
                'Не приступал' => 'red',
            ];
        @endphp

        @foreach ($orders as $order)
            <li style="color: {{ $colors[$order['status']] ?? 'gray' }}">
                <a href="/orders/{{ $order['id'] }}">
                    {{ $order['client'] }}
                </a>
                - {{ $order['price'] }} Р
            </li>
        @endforeach
    </ul>
    <br>
    Сумма заказов: {{ $ordersSum }} Р
</body>

</html>
