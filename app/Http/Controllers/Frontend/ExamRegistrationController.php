<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ExamDate;
use App\Models\ExamRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamRegistrationController extends Controller
{

    public function index(Course $course)
    {
        $user = Auth::user();

        // Ensure student owns the course
        if (! $user || ! $user->courses()->where('courses.id', $course->id)->exists()) {
            abort(403, 'You are not enrolled in this course.');
        }

        $dates = $course->examDates()
            ->where('is_active', true)
            ->orderBy('date', 'asc')
            ->get();

        return view('frontend.student.exams.index', compact('course', 'dates'));
    }

    // Register student for an exam date
    public function registerold(Request $request, Course $course)
    {
        $user = Auth::user();

        if (! $user || ! $user->courses()->where('courses.id', $course->id)->exists()) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => 'You are not enrolled in this course.'])
                : back()->with('error', 'You are not enrolled in this course.');
        }

        $request->validate([
            'exam_date_id' => 'required|exists:exam_dates,id',
        ]);

        $examDate = ExamDate::findOrFail($request->exam_date_id);

        if ($examDate->course_id != $course->id) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => 'Invalid exam date selection.'])
                : back()->with('error', 'Invalid exam date selection.');
        }

        if ($examDate->registrations()->count() >= $examDate->capacity) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => 'This exam date is full.'])
                : back()->with('error', 'This exam date is full.');
        }

        $existing = ExamRegistration::where('student_id', $user->id)
            ->whereHas('examDate', fn($q) => $q->where('course_id', $course->id))
            ->with('examDate')
            ->first();

        if ($existing) {
            $datePart = \Carbon\Carbon::parse($existing->examDate->date)->format('Y-m-d');
            $currentExamDate = \Carbon\Carbon::parse($datePart . ' ' . $existing->examDate->start_time);

            // Check if same slot is being re-selected
            if ($existing->exam_date_id == $examDate->id) {
                return $request->expectsJson()
                    ? response()->json([
                        'status' => 'same',
                        'message' => 'You are already registered for this exam on ' .
                            \Carbon\Carbon::parse($existing->examDate->date)->format('F j, Y') .
                            ' (' . $existing->examDate->start_time . ' - ' . $existing->examDate->end_time . ').'
                    ])
                    : back()->with('info', 'You are already registered for this exam.');
            }

            // Disallow change if exam is today or past
            if ($currentExamDate->isToday() || $currentExamDate->isPast()) {
                return $request->expectsJson()
                    ? response()->json(['status' => 'error', 'message' => 'You cannot change your exam date now as your exam is today or has already passed.'])
                    : back()->with('error', 'You cannot change your exam date now as your exam is today or has already passed.');
            }

            // Handle confirmation and change
            if ($request->boolean('confirm_change')) {
                $existing->delete();

                ExamRegistration::create([
                    'exam_date_id' => $examDate->id,
                    'student_id' => $user->id,
                    'status' => 'registered',
                ]);

                return $request->expectsJson()
                    ? response()->json(['status' => 'success', 'message' => 'Your exam date has been changed successfully.'])
                    : back()->with('success', 'Your exam date has been changed successfully.');
            }

            // Ask for confirmation via AJAX
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'confirm',
                    'message' => 'You are already registered for this exam.',
                    'current_date' => \Carbon\Carbon::parse($existing->examDate->date)->format('F j, Y'),
                    'current_time' => $existing->examDate->start_time . ' - ' . $existing->examDate->end_time,
                ]);
            }

            return back()->with('error', 'You are already registered for this exam.');
        }

        // Normal registration
        ExamRegistration::create([
            'exam_date_id' => $examDate->id,
            'student_id' => $user->id,
            'status' => 'registered',
        ]);

        return $request->expectsJson()
            ? response()->json(['status' => 'success', 'message' => 'You have successfully registered for your exam date.'])
            : back()->with('success', 'You have successfully registered for your exam date.');
    }   

    public function register(Request $request, Course $course)
    {
        $user = Auth::user();

        // Ensure user is enrolled in course
        if (! $user || ! $user->courses()->where('courses.id', $course->id)->exists()) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => 'You are not enrolled in this course.'])
                : back()->with('error', 'You are not enrolled in this course.');
        }

        $request->validate([
            'exam_date_id' => 'required|exists:exam_dates,id',
        ]);

        $examDate = ExamDate::findOrFail($request->exam_date_id);

        // Validate selected exam belongs to same course
        if ($examDate->course_id != $course->id) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => 'Invalid exam date selection.'])
                : back()->with('error', 'Invalid exam date selection.');
        }

        // Check capacity
        if ($examDate->registrations()->count() >= $examDate->capacity) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => 'This exam date is full.'])
                : back()->with('error', 'This exam date is full.');
        }

        // Check for existing registration in same course
        $existing = ExamRegistration::where('student_id', $user->id)
            ->whereHas('examDate', fn($q) => $q->where('course_id', $course->id))
            ->with('examDate')
            ->first();

        if ($existing) {
            $existingDate = \Carbon\Carbon::parse($existing->examDate->date);
            $currentDate = \Carbon\Carbon::now();

            // If already registered for a future exam, prevent re-registration
            if ($existingDate->isFuture()) {
                // If trying to register for the same slot again
                if ($existing->exam_date_id == $examDate->id) {
                    return $request->expectsJson()
                        ? response()->json([
                            'status' => 'same',
                            'message' => 'You are already registered for this exam on ' .
                                $existingDate->format('F j, Y') .
                                ' (' . $existing->examDate->start_time . ' - ' . $existing->examDate->end_time . ').'
                        ])
                        : back()->with('info', 'You are already registered for this exam.');
                }

                // Block re-registration for other future dates
                return $request->expectsJson()
                    ? response()->json([
                        'status' => 'blocked',
                        'message' => 'You are already registered for this course’s upcoming exam on ' .
                            $existingDate->format('F j, Y') .
                            ' (' . $existing->examDate->start_time . ' - ' . $existing->examDate->end_time . ').<br>You can change your slot only after this date has passed.',
                    ])
                    : back()->with('error', 'You are already registered for this exam.');
            }

            // If exam is today or past, allow slot change only if confirmed
            if ($existingDate->isToday() || $existingDate->isPast()) {
                $existing->delete();

                ExamRegistration::create([
                    'exam_date_id' => $examDate->id,
                    'student_id' => $user->id,
                    'status' => 'registered',
                ]);

                return $request->expectsJson()
                    ? response()->json(['status' => 'success', 'message' => 'You have successfully registered for your exam date.'])
                    : back()->with('success', 'You have successfully registered for your exam date.');
            }
        }

        // Normal registration if none exist
        ExamRegistration::create([
            'exam_date_id' => $examDate->id,
            'student_id' => $user->id,
            'status' => 'registered',
        ]);

        return $request->expectsJson()
            ? response()->json(['status' => 'success', 'message' => 'You have successfully registered for your exam date.'])
            : back()->with('success', 'You have successfully registered for your exam date.');
    }

    // List all registered exams for student
    public function myExams()
    {
        $user = Auth::user();
        $registrations = $user->examRegistrations()
            ->with('examDate.course')
            ->latest()
            ->paginate(10);

        return view('frontend.student.exams.my-exams', compact('registrations'));
    }
}
