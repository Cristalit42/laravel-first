<x-layout>
    <x-slot:title>{{ $client->name }}</x-slot:title>


    <h1>{{ $client->name }}</h1>
    <ul>
        <li>Имя:{{ $client->name }}</li>
        <li>Телефон: {{ $client->phone }}</li>
        <li>Email: {{ $client->email }}</li>
        <li>Заметки: {{ $client->note }}</li>
    </ul>

    <a href="/clients/{{ $client->id }}/edit">Редактировать клиента</a>
</x-layout>
