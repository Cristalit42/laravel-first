@props(['order' => null])

<div>
    <label>Клиент</label>
    <input type="text" name="client" value="{{ old('client', $order?->client) }}">
    @error('client')
        <p style="color: red">{{ $message }}</p>
    @enderror

</div>

<div>
    <label>Цена</label>
    <input type="number" name="price" value="{{ old('price', $order?->price) }}">

    @error('price')
        <p style="color: red">{{ $message }}</p>
    @enderror
</div>

<div>
    <label>Статус</label>
    <select name="status">
        <option value="">Выберите статус</option>
        @foreach (['Не приступал', 'В работе', 'Готов'] as $status)
            <option value="{{ $status }}" @selected(old('status', $order?->status) === $status)>{{ $status }}</option>
        @endforeach
    </select>

    @error('status')
        <p style="color: red">{{ $message }}</p>
    @enderror
</div>
