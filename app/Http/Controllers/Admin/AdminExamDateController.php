<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ExamDate;
use Illuminate\Http\Request;

class AdminExamDateController extends Controller
{
    public function index()
    {
        $courses = Course::with(['examDates.registrations'])->orderBy('title')->get();
        return view('admin.exam_dates.index', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id'  => 'required|exists:courses,id',
            'date'       => 'required|date',
            'start_time' => 'required',
            'end_time'   => 'required|after:start_time',
            'capacity'   => 'required|integer|min:1',
        ]);

        ExamDate::create([
            'course_id'  => $request->course_id,
            'date'       => $request->date,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
            'capacity'   => $request->capacity,
            'is_active'  => true,
        ]);

        return back()->with('success', 'Exam date added successfully!');
    }

    public function toggleStatus($id)
    {
        $exam = ExamDate::findOrFail($id);
        $exam->update(['is_active' => ! $exam->is_active]);

        return back()->with('success', 'Exam status updated.');
    }

    public function destroy($id)
    {
        $exam = ExamDate::withCount('registrations')->findOrFail($id);

        if ($exam->registrations_count > 0) {
            return back()->with('error', 'Cannot delete — students already registered.');
        }

        $exam->delete();
        return back()->with('success', 'Exam deleted successfully.');
    }

    public function showStudents($id)
    {
        $exam = ExamDate::with(['students'])->findOrFail($id);
        return view('admin.exam_dates.students', compact('exam'));
    }
}
