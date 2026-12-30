<x-layout>
    <x-slot:title>Список клиентов</x-slot:title>


    <h1>Список клиентов</h1>

    <ul>
        @forelse ($clients as $client)
            <li>
                <ul>
                    <li><a href="/clients/{{ $client->id }}">Имя:{{ $client->name }}</a></li>
                    <li>Телефон: {{ $client->phone }}</li>
                    <li>Email: {{ $client->email }}</li>
                    <li>Заметки: {{ $client->note }}</li>
                </ul>
            </li>
        @endforelse
        <p>Тут пока что пусто</p>
        @empty
    </ul>

    <a href="/clients/create">Добавить клиента</a>
</x-layout>
