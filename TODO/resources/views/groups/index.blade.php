@extends('layouts.app')

@section('content')
<h1>Список групп</h1>
<a href="{{ route('groups.create') }}">Создать новую группу</a>
<ul>
@foreach($groups as $group)
    <li>
        <a href="{{ route('groups.show', $group->id) }}">{{ $group->title }}</a>
        ({{ $group->is_active ? 'Активна' : 'Неактивна' }})

        <!-- Кнопка удалить -->
        <form action="{{ route('groups.destroy', $group->id) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Вы уверены, что хотите удалить эту группу?')">Удалить</button>
        </form>
    </li>
@endforeach
</ul>
@endsection