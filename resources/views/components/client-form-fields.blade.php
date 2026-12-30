@props(['client' => null])

<div style="display: flex; flex-direction: column; gap: 20px;">
    <label>
        Имя клиента
        <input type="text" name="name" value="{{ old('name', $client?->name) }}">
        @error('name')
            <p style="color: red">{{ $message }}</p>
        @enderror
    </label>
    <label>
        Телефон клиента
        <input type="tel" name="phone" value="{{ old('phone', $client?->phone) }}">
        @error('phone')
            <p style="color: red">{{ $message }}</p>
        @enderror
    </label>
    <label>
        Почта клиента
        <input type="email" name="email" value="{{ old('email', $client?->email) }}">
        @error('email')
            <p style="color: red">{{ $message }}</p>
        @enderror
    </label>
    <label>
        Заметки
        <textarea name="note" cols="30" rows="10">{{ old('note', $client?->note) }}</textarea>
        @error('note')
            <p style="color: red">{{ $message }}</p>
        @enderror
    </label>

</div>
