<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::withCount(['sections', 'questions'])->get();
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'thumbnail' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        Course::create($data);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Curso creado correctamente');
    }

    public function show(Course $course)
    {
        $course->load('sections.videos', 'questions');
        return view('admin.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'thumbnail' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $course->update($data);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Curso actualizado');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return back()->with('success', 'Curso eliminado');
    }

    // ===============================
    // ASIGNACIÓN DE USUARIOS
    // ===============================
    public function showAssignUsers(Course $course)
    {
        $users = User::role(['colaborador', 'instructor'])->get();
        $assigned = $course->users->pluck('id')->toArray();

        return view('admin.courses.assign-users', compact('course', 'users', 'assigned'));
    }

    public function assignUsers(Request $request, Course $course)
    {
        $request->validate([
            'users' => 'array'
        ]);

        $syncData = collect($request->users)->mapWithKeys(fn ($id) => [
            $id => ['progress' => 0]
        ]);

        $course->users()->sync($syncData);

        return back()->with('success', 'Usuarios asignados');
    }
}