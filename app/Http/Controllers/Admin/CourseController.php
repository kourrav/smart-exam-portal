<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    /**
     * Display a listing of courses with search & filter.
     */
    public function index(Request $request)
    {
        $q = $request->query('q');
        $category_id = $request->query('category_id');

        $categories = Category::orderBy('name')->get();

        $coursesQuery = Course::with('category')->latest();

        if ($q) {
            $coursesQuery->search($q);
        }

        if ($category_id) {
            $coursesQuery->where('category_id', $category_id);
        }

        $courses = $coursesQuery->paginate(10)->withQueryString();

        return view('admin.courses.index', compact('courses', 'categories', 'q', 'category_id'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.courses.create', compact('categories'));
    }

    /**
     * Store the course.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => ['nullable', 'exists:categories,id'],
            'image' => 'required|image|max:4096', // 4MB
            'is_active' => 'nullable|boolean',
            'price' => 'required|numeric|min:0',
        ]);

        // store image under storage/app/public/courses
        $path = $request->file('image')->store('courses', 'public'); // returns 'courses/abcd.jpg'

        // generate course_id CRS-001 style
        $course_id = $this->generateCourseId();

        $course = Course::create([
            'course_id' => $course_id,
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'description' => $validated['description'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'image' => $path,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'price' => $validated['price'],
        ]);

        return redirect()->route('admin.courses.index')->with('success', 'Course created successfully.');
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course)
    {
        $course->load('category');
        return view('admin.courses.show', compact('course'));
    }

    /**
     * Show the form for editing the course.
     */
    public function edit(Course $course)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.courses.edit', compact('course', 'categories'));
    }

    /**
     * Update the course.
     */
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => ['required','string','max:255'],
            'description' => 'nullable|string',
            'category_id' => ['nullable','exists:categories,id'],
            'image' => 'nullable|image|max:4096',
            'is_active' => 'nullable|boolean',
            'price' => 'required|numeric|min:0',
        ]);

        // if new image uploaded, store and replace path (do NOT delete old file on soft-delete)
        if ($request->hasFile('image')) {
            // delete previous file if exists to avoid orphan files (optional)
            if ($course->image && Storage::disk('public')->exists($course->image)) {
                Storage::disk('public')->delete($course->image);
            }
            $path = $request->file('image')->store('courses', 'public');
            $course->image = $path;
        }

        $course->title = $validated['title'];
        $course->slug = Str::slug($validated['title']);
        $course->description = $validated['description'] ?? null;
        $course->category_id = $validated['category_id'] ?? null;
        $course->is_active = $request->has('is_active') ? 1 : 0;
        $course->price = $validated['price'];

        $course->save();

        return redirect()->route('admin.courses.index')->with('success', 'Course updated successfully.');
    }

    /**
     * Soft delete the course.
     */
    public function destroy(Course $course)
    {
        $course->delete(); // soft delete (deleted_at set)
        return redirect()->route('admin.courses.index')->with('success', 'Course deleted (soft) successfully.');
    }

    /**
     * Toggle active status.
     */
    public function toggle(Course $course)
    {
        $course->is_active = ! $course->is_active;
        $course->save();

        if (request()->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'is_active' => (bool)$course->is_active,
                'message' => 'Course status updated.'
            ]);
        }

        return redirect()->back()->with('success', 'Course status updated.');
    }

    /**
     * Generate next CRS-XXX id.
     */
    private function generateCourseId()
    {
        // find last course id that matches pattern CRS-###, ordered by id desc
        $last = Course::whereNotNull('course_id')
            ->where('course_id', 'like', 'CRS-%')
            ->orderBy('id', 'desc')
            ->first();

        if (! $last || ! preg_match('/CRS-(\d+)/', $last->course_id, $m)) {
            $num = 1;
        } else {
            $num = (int)$m[1] + 1;
        }

        return sprintf('CRS-%03d', $num);
    }
}
