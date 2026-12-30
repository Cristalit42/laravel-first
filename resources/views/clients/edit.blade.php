<x-layout>
    <x-slot:title>Редактирование клиента</x-slot:title>

    <h1>Редактирование клиента</h1>

    <form method="POST" action="/clients/{{ $client->id }}">
        @csrf
        @method('PATCH')

        <x-client-form-fields :client="$client" />

        <button type="submit">Обновить</button>
    </form>

    <form method="POST" action="/clients/{{ $client->id }}">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Удалить клиента?')">Удалить</button>
    </form>

</x-layout>
