<x-layout>
    <x-slot:title>Новый заказ</x-slot:title>

    <h1>Новый заказ</h1>

    <form method="POST" action="/orders">
        @csrf

        <div>
            <label>Клиент</label>
            <input type="text" name="client" value="{{ old('client') }}">
            @error('client')
                <p style="color: red">{{ $message }}</p>
            @enderror

        </div>

        <div>
            <label>Цена</label>
            <input type="number" name="price" value="{{ old('price') }}">

            @error('price')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Статус</label>
            <select name="status">
                <option value="">Выберите статус</option>
                @foreach (['Не приступал', 'В работе', 'Готов'] as $status)
                    <option value="{{ $status }}" @selected(old('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>

            @error('status')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Создать</button>
    </form>



</x-layout>
