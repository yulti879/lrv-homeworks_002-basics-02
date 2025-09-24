@extends('layouts.app')

@section('content')
<h1>Создать группу</h1>

<form method="POST" action="{{ route('groups.store') }}">
    @csrf
    <label>Название группы:
        <input type="text" name="title" value="{{ old('title') }}">
    </label>
    <label>Дата начала:
        <input type="date" name="start_from" value="{{ old('start_from') }}">
    </label>
    <label>Активна:
        <select name="is_active">
            <option value="1">Да</option>
            <option value="0">Нет</option>
        </select>
    </label>
    <button type="submit">Создать</button>
</form>

<a href="{{ route('groups.index') }}">Назад к списку групп</a>
@endsection