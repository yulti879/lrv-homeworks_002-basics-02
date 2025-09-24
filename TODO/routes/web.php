<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\StudentController;

// Главная страница (можно оставить дефолтную)
Route::get('/', function () {
    return view('welcome');
});

// Маршруты для групп
Route::resource('groups', GroupController::class);

// Вложенные маршруты студентов в группу (создание и сохранение)
Route::prefix('groups/{group}')->group(function () {
    Route::get('students/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('students', [StudentController::class, 'store'])->name('students.store');
});

// Остальные маршруты студентов (просмотр, редактирование, обновление, удаление)
Route::resource('students', StudentController::class)->except(['create', 'store']);