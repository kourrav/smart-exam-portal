@extends('admin.layouts.app')

@section('title', 'Exam Dates - ' . $course->title)

@section('content')
<div class="px-4 sm:px-0 max-w-3xl">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Exam Dates for {{ $course->title }}</h1>
        <a href="{{ route('admin.courses.exams.create', $course) }}" class="px-3 py-2 bg-indigo-600 text-white rounded">Add Date</a>
    </div>

    <div class="bg-white p-4 rounded shadow">
        @forelse($dates as $d)
            <div class="flex justify-between items-center border-b py-3">
                <div>
                    <div class="font-semibold">{{ $d->date->format('Y-m-d') }} @if($d->start_time) ({{ $d->start_time }} - {{ $d->end_time }}) @endif</div>
                    <div class="text-xs text-gray-500">Capacity: {{ $d->capacity }} • Registered: {{ $d->registrations()->count() }} • Remaining: {{ $d->remaining() }}</div>
                </div>
                <div class="flex items-center gap-2">
                    <form action="{{ route('admin.courses.exams.destroy', ['course' => $course->id, 'examDate' => $d->id]) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm text-red-600" onclick="return confirm('Delete exam date?')">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-sm text-gray-500 p-4">No exam dates set for this course.</div>
        @endforelse
    </div>
</div>
@endsection
