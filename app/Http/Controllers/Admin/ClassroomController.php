<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::with(['teacher', 'users'])
            ->withCount('users')
            ->orderBy('name')
            ->get();

        return view('admin.classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        $classroom = new Classroom;

        return view('admin.classrooms.form', [
            'classroom' => $classroom,
            'teachers' => $this->availableTeachers(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:classrooms,name'],
            'teacher_id' => ['required', 'integer', Rule::in($this->availableTeachers()->modelKeys())],
        ]);

        Classroom::create($data);

        return redirect()->route('admin.classrooms.index')->with('success', 'Kelas ditambahkan.');
    }

    public function edit(Classroom $classroom)
    {
        return view('admin.classrooms.form', [
            'classroom' => $classroom,
            'teachers' => $this->availableTeachers($classroom),
        ]);
    }

    public function update(Request $request, Classroom $classroom)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('classrooms', 'name')->ignore($classroom->id)],
            'teacher_id' => ['required', 'integer', Rule::in($this->availableTeachers($classroom)->modelKeys())],
        ]);

        $classroom->update($data);

        return redirect()->route('admin.classrooms.index')->with('success', 'Kelas diperbarui.');
    }

    public function destroy(Classroom $classroom)
    {
        $classroom->delete();

        return redirect()->route('admin.classrooms.index')->with('success', 'Kelas dihapus.');
    }

    private function availableTeachers(?Classroom $classroom = null)
    {
        $assignedTeacherIds = Classroom::query()
            ->whereNotNull('teacher_id')
            ->when($classroom?->exists, fn ($query) => $query->whereKeyNot($classroom->id))
            ->pluck('teacher_id');

        return User::role('guru')
            ->whereNotIn('id', $assignedTeacherIds)
            ->orderBy('name')
            ->get();
    }
}