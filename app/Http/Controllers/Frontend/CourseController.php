<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // public catalog: list all purchasable courses (active)
    public function index(Request $request)
    {
        $q = $request->query('q');
        $courses = Course::where('is_active', 1)
            ->when($q, fn($qb) => $qb->where('title', 'like', "%{$q}%"))
            ->orderBy('title')
            ->paginate(12);

        return view('frontend.courses.index', compact('courses', 'q'));
    }

    // show course detail (by slug)
    public function show(Course $course)
    {
        // ensure active or allow viewing
        return view('frontend.courses.show', compact('course'));
    }
}
