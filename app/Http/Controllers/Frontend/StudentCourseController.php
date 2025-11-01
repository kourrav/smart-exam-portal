<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ExamDate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentCourseController extends Controller
{
    // Student dashboard: show purchased and available courses
    public function index()
    {
        $student = Auth::user();

        $purchasedCourseIds = $student->courses()->pluck('courses.id')->toArray();

        $purchasedCourses = Course::whereIn('id', $purchasedCourseIds)->where('is_active', 1)->get();
        $availableCourses = Course::whereNotIn('id', $purchasedCourseIds)->where('is_active', 1)->get();

        return view('frontend.student.courses.index', compact('purchasedCourses', 'availableCourses'));
    }

    // View specific course content
    public function view(Course $course)
    {
        $student = Auth::user();
        if (! $student->courses->contains($course->id)) {
            abort(403, 'You do not have access to this course.');
        }

        return view('frontend.student.courses.view', compact('course'));
    }

    // Choose Exam Date
    public function chooseExam(Course $course)
    {
        $student = Auth::user();

        if (! $student->courses->contains($course->id)) {
            abort(403, 'You must purchase this course first.');
        }

        $examDates = ExamDate::where('course_id', $course->id)->where('is_active', 1)->orderBy('date', 'asc')->get();

        return view('frontend.student.exams.choose', compact('course', 'examDates'));
    }
}
