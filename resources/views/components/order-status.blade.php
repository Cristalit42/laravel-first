@props(['status'])

@php
    $colors = [
        'Готов' => 'green',
        'В работе' => 'rgb(28, 86, 211)',
        'Не приступал' => 'red',
    ];
@endphp

<span style="color: {{ $colors[$status] ?? 'gray' }}">
    {{ $status }}
</span>
