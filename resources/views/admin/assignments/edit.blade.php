@extends('admin.layouts.app')

@section('title', 'Assign Courses - ' . $student->name)

@section('content')
<div class="px-4 sm:px-0 max-w-3xl">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Assign Courses to: {{ $student->name }}</h1>
            <div class="text-sm text-gray-500">{{ $student->email }}</div>
        </div>
        <a href="{{ route('admin.assignments.index') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Back</a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow sm:rounded-lg p-6">
        <form id="assignCourseForm" action="{{ route('admin.assignments.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <div>
                    <label for="courses_select" class="block text-sm font-medium text-gray-700">Select Courses</label>
                    <select name="courses[]" id="courses_select" class="select2" multiple="multiple" data-placeholder="Select courses to assign">
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ in_array($course->id, $assigned) ? 'selected' : '' }}>
                                {{ $course->course_id ?? $course->id }} — {{ $course->title }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">You can select multiple courses.</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-700">Currently Assigned</h3>
                    <div class="mt-2 space-y-2" id="assigned-list">
                        @forelse($student->courses()->with('category')->get() as $c)
                            <div class="flex items-center justify-between border p-2 rounded">
                                <div>
                                    <div class="font-semibold">{{ $c->course_id ?? $c->id }} — {{ $c->title }}</div>
                                    <div class="text-xs text-gray-500">{{ $c->category?->name ?? '—' }}</div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="detach-btn text-sm text-red-600" data-url="{{ route('admin.assignments.detach', ['student' => $student->id, 'course' => $c->id]) }}">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="text-sm text-gray-500">No courses assigned yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-x-3">
                <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Save Assignments</button>
            </div>
        </form>
    </div>
</div>
@endsection
