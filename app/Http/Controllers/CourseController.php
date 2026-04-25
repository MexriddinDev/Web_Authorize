<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            $courses = Course::with('teacher')->latest()->paginate(10);
        } elseif ($user->hasRole('teacher')) {
            $courses = Course::with('teacher')
                ->where('teacher_id', $user->id)
                ->latest()
                ->paginate(10);
        } else {
            $courses = Course::with('teacher')
                ->where('is_active', true)
                ->latest()
                ->paginate(10);
        }

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        $this->authorize('create', Course::class);

        return view('courses.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Course::class);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $request->user()->courses()->create($data);

        return redirect()->route('courses.index')->with('status', 'Kurs qo‘shildi.');
    }

    public function edit(Course $course)
    {
        $this->authorize('update', $course);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $this->authorize('update', $course);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $course->update($data);

        return redirect()->route('courses.index')->with('status', 'Kurs yangilandi.');
    }

    public function destroy(Course $course)
    {
        $this->authorize('delete', $course);

        $course->delete();

        return redirect()->route('courses.index')->with('status', 'Kurs o‘chirildi.');
    }
}
