<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class AdminCourseAssignmentController extends Controller
{
    public function index()
    {
        $courses = Course::with('students')->orderBy('title')->get();
        $students = User::role('student')->where('is_active', 1)->orderBy('name')->get();

        return view('admin.assignments.index', compact('courses', 'students'));
    }

    public function assign(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'student_ids' => 'required|array|min:1',
        ]);

        $course = Course::findOrFail($request->course_id);
        $assignedStudentIds = $course->students()->pluck('student_id')->toArray();

        // Remove already assigned students to prevent duplicates
        $newStudents = array_diff($request->student_ids, $assignedStudentIds);

        if (empty($newStudents)) {
            return back()->with('error', 'All selected students are already assigned to this course.');
        }

        $course->students()->syncWithoutDetaching($newStudents);

        return back()->with('success', 'Course assigned successfully!');
    }

    public function detach(Request $request, Course $course, User $student)
    {
        // Prevent detaching if purchased/enrolled
        $purchased = $student->purchases()->where('course_id', $course->id)->exists();

        if ($purchased) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cannot remove this student — they have already purchased/enrolled in this course.'
            ], 403);
        }

        $course->students()->detach($student->id);

        return response()->json([
            'status' => 'success',
            'message' => 'Student successfully detached from course.'
        ]);
    }
}
