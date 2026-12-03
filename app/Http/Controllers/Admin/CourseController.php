<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\Course;

class CourseController extends Controller
{
    // Show all courses
    public function index()
    {
        $courses = Course::orderBy('code')->get();

        return view('admin.courses', compact('courses'));
    }

    // Show the add course form
    public function create()
    {
        return view('admin.create-course');
    }

    // Save a new course
    public function store(CourseRequest $request)
    {
        $data = $request->validated();

        Course::create([
            'code' => $data['course_code'],
            'name' => $data['course_name'],
            'description' => $data['description'],
            'credits' => $data['credits'],
            'prerequisites' => $data['prerequisites'] ?? '',
        ]);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course added successfully.');
    }

    // Show one course
    public function show(string $id)
    {
        return redirect()->route('admin.courses.edit', $id);
    }

    // Show the edit course form
    public function edit(string $id)
    {
        $course = Course::findOrFail($id);

        return view('admin.edit-course', compact('course'));
    }

    // Update a course
    public function update(CourseRequest $request, string $id)
    {
        $course = Course::findOrFail($id);
        $data = $request->validated();

        $course->update([
            'code' => $data['course_code'],
            'name' => $data['course_name'],
            'description' => $data['description'],
            'credits' => $data['credits'],
            'prerequisites' => $data['prerequisites'] ?? '',
        ]);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course updated successfully.');
    }

    // Delete a course
    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);

        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
