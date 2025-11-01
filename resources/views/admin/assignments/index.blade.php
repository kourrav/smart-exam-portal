@extends('admin.layouts.app')

@section('title', 'Assign Courses to Students')

@section('content')
<div class="p-6">
    <h1 class="text-3xl font-bold text-indigo-700 mb-8">🎓 Manage Course Assignments</h1>

    {{-- Assignment Form --}}
    <div class="bg-white rounded-xl shadow p-6 mb-10">
        <form method="POST" action="{{ route('admin.course.assign') }}" class="space-y-6">
            @csrf

            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Select Course</label>
                    <select name="course_id" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">-- Select Course --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Select Students</label>
                    <select name="student_ids[]" multiple class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 h-40">
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->email }})</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Hold <kbd>Ctrl</kbd> or <kbd>Cmd</kbd> to select multiple students.</p>
                </div>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 font-semibold">
                Assign Course
            </button>
        </form>
    </div>

    {{-- Assigned Courses --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">📚 Assigned Courses & Students</h2>

        @forelse($courses as $course)
            <div class="mb-8 border-b border-gray-200 pb-4">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-indigo-700">{{ $course->title }}</h3>
                    <span class="text-sm text-gray-500">{{ $course->students->count() }} assigned</span>
                </div>

                @if($course->students->count())
                    <ul class="mt-4 grid md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($course->students as $student)
                            <li class="flex justify-between items-center bg-gray-50 p-3 rounded-lg shadow-sm">
                                <span class="text-gray-800">{{ $student->name }} <span class="text-sm text-gray-500">({{ $student->email }})</span></span>                                
                                <button type="button"
                                    class="confirm-assign-delete text-red-600 hover:underline"
                                    data-url="{{ route('admin.course.detach', [$course->id, $student->id]) }}">
                                    Delete
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-500 mt-2">No students assigned to this course.</p>
                @endif
            </div>
        @empty
            <p class="text-gray-600">No courses found.</p>
        @endforelse
    </div>
</div>
@endsection
