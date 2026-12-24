<h1>Заметки</h1>

@forelse ($notes as $note)
    <h2>{{ $note->title }}</h2>
    <p>{{ $note->body }}</p>
@empty
    <p>Пока пусто</p>
@endforelse