@props(['amount'])


@php

    $price = number_format($amount, 0, '', ' ');

@endphp


<span>{{ $price }} ₽</span>
