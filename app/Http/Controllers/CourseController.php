<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $courses = Course::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('course.courses', compact('courses', 'search'));
    }

    public function create(): View
    {
        return view('course.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['bail', 'required', 'string', 'min:2', 'max:255', 'unique:courses,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Course name is required.',
            'name.min' => 'Course name must be at least 2 characters.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        Course::create($validated);

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    public function show(string $id): View
    {
        $course = Course::findOrFail($id);

        return view('course.show', compact('course'));
    }

    public function edit(string $id): View
    {
        $course = Course::findOrFail($id);

        return view('course.edit', compact('course'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $course = Course::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => ['bail', 'required', 'string', 'min:2', 'max:255', Rule::unique('courses', 'name')->ignore($course->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Course name is required.',
            'name.min' => 'Course name must be at least 2 characters.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        $course->update($validated);

        return redirect()->route('courses.show', $course->id)->with('success', 'Course updated successfully.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $course = Course::findOrFail($id);
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }

    public function student_courses(string $id): View
    {
        $course = Course::with('students')->findOrFail($id);

        return view('course.students', compact('course'));
    }
}
