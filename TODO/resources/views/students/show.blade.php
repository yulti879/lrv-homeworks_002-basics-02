@extends('layouts.app')

@section('content')
<h1>{{ $student->surname }} {{ $student->name }}</h1>

<p>Группа: 
    <a href="{{ route('groups.show', $student->group->id) }}">
        {{ $student->group->title }}
    </a>
</p>

<!-- Ссылки на редактирование и удаление студента -->
<a href="{{ route('students.edit', $student->id) }}">Редактировать студента</a>

<form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline-block;">
    @csrf
    @method('DELETE')
    <button type="submit" onclick="return confirm('Вы уверены, что хотите удалить этого студента?')">Удалить студента</button>
</form>

<a href="{{ route('groups.show', $student->group->id) }}">Назад к группе</a>
@endsection