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
    </nav>

    <main>
        {{ $slot }}
    </main>
</body>

</html>
