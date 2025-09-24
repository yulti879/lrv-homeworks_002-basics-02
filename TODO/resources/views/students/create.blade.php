@extends('layouts.app')

@section('content')
<h1>Добавить студента в группу {{ $group->title }}</h1>

<form method="POST" action="{{ route('students.store', $group->id) }}">
    @csrf
    <label>Фамилия:
        <input type="text" name="surname">
    </label>
    <label>Имя:
        <input type="text" name="name">
    </label>
    <button type="submit">Добавить</button>
</form>

<a href="{{ route('groups.show', $group->id) }}">Назад к группе</a>
@endsection