<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ExamDate;
use Illuminate\Http\Request;

class CourseExamController extends Controller
{
    public function index(Course $course)
    {
        $dates = ExamDate::where('course_id', $course->id)->orderBy('date')->get();
        return view('admin.exams.index', compact('course', 'dates'));
    }

    public function create(Course $course)
    {
        return view('admin.exams.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $request->validate([
            'date' => 'required|date',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'capacity' => 'nullable|integer|min:1'
        ]);

        ExamDate::create([
            'course_id' => $course->id,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'capacity' => $request->capacity,
            'is_active' => true,
        ]);

        return redirect()->route('admin.courses.exams.index', $course)
                         ->with('success', 'Exam date added successfully.');
    }

    public function edit(ExamDate $exam)
    {
        $courses = Course::all();
        return view('admin.exams.edit', compact('exam', 'courses'));
    }

    public function update(Request $request, ExamDate $exam)
    {
        $exam->update($request->all());
        return redirect()->route('admin.exams.index')->with('success', 'Exam updated successfully.');
    }

    public function destroy(Course $course, ExamDate $examDate)
    {
        $examDate->delete();
        return redirect()->route('admin.courses.exams.index', $course)
                         ->with('success', 'Exam date deleted.');
    }

    public function toggleActive(ExamDate $exam)
    {
        $exam->update(['is_active' => !$exam->is_active]);
        return response()->json(['success' => true]);
    }
}
