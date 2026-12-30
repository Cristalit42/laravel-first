<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Трекер заказов' }}</title>
</head>

<body>
    <nav>
        <a href="/orders">Заказы</a> |
        <a href="/about">Обо мне</a>
        <a href="/clients">Клиенты</a>
    </nav>

    <main>
        @if (session('success'))
            <p style="color: green">{{ session('success') }}</p>
        @endif

        {{ $slot }}
    </main>
</body>

</html>
