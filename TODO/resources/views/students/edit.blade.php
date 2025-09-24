@extends('layouts.app')

@section('content')
<h1>Редактировать студента</h1>

<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label for="surname">Фамилия:</label>
        <input type="text" name="surname" id="surname" value="{{ old('surname', $student->surname) }}">
        @error('surname')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="name">Имя:</label>
        <input type="text" name="name" id="name" value="{{ old('name', $student->name) }}">
        @error('name')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <button type="submit">Сохранить</button>
</form>

<a href="{{ route('groups.show', $student->group_id) }}">Назад к группе</a>
@endsection