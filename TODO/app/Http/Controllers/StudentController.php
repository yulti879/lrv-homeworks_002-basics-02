<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;
use App\Models\Student;

class StudentController extends Controller
{
    // GET /students — список всех студентов (опционально)
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // GET /groups/{group}/students/create — форма добавления студента к группе
    public function create(Group $group)
    {
        return view('students.create', compact('group'));
    }

    // POST /groups/{group}/students — сохранение студента в группе
    public function store(Request $request, Group $group)
    {
        $request->validate([
            'surname' => 'required|string|max:255',
            'name' => 'required|string|max:255',
        ]);

        $group->students()->create($request->all());

        return redirect()->route('groups.show', $group->id);
    }

    // GET /students/{student} — просмотр студента
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // GET /students/{student}/edit — форма редактирования студента
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // PUT/PATCH /students/{student} — обновление студента
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'surname' => 'required|string|max:255',
            'name' => 'required|string|max:255',
        ]);

        $student->update($request->all());

        return redirect()->route('groups.show', $student->group_id);
    }

    // DELETE /students/{student} — удаление студента
    public function destroy(Student $student)
    {
        $groupId = $student->group_id;
        $student->delete();
        return redirect()->route('groups.show', $groupId);
    }
}