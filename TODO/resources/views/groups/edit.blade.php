@extends('layouts.app')

@section('content')
<h1>Редактировать группу</h1>

<form method="POST" action="{{ route('groups.update', $group->id) }}">
    @csrf
    @method('PUT')
    <label>Название группы:
        <input type="text" name="title" value="{{ $group->title }}">
    </label>
    <label>Дата начала:
        <input type="date" name="start_from" value="{{ $group->start_from }}">
    </label>
    <label>Активна:
        <select name="is_active">
            <option value="1" {{ $group->is_active ? 'selected' : '' }}>Да</option>
            <option value="0" {{ !$group->is_active ? 'selected' : '' }}>Нет</option>
        </select>
    </label>
    <button type="submit">Обновить</button>
</form>

<a href="{{ route('groups.index') }}">Назад к списку групп</a>
@endsection