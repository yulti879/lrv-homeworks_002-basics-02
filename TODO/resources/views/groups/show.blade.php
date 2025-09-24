@extends('layouts.app')

@section('content')
<h1>{{ $group->title }}</h1>
<p>Дата начала: {{ $group->start_from }}</p>
<p>Статус: {{ $group->is_active ? 'Активна' : 'Неактивна' }}</p>

<h2>Студенты группы</h2>
<a href="{{ route('students.create', $group->id) }}">Добавить студента</a>
<ul>
@foreach($students as $student)
    <li>
        <a href="{{ route('students.show', $student->id) }}">
            {{ $student->surname }} {{ $student->name }}
        </a>
    </li>
@endforeach
</ul>

<a href="{{ route('groups.index') }}">Назад к списку групп</a>
@endsection