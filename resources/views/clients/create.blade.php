<x-layout>
    <x-slot:title>Добавить клиента</x-slot:title>


    <h1>Добавить клиента</h1>

    <form method="POST" action="/clients">
        @csrf

        <x-client-form-fields />

        <button type="submit">Добавить</button>

    </form>

</x-layout>
