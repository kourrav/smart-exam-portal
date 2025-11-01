@extends('frontend.layouts.app')

@section('title', 'Exam Dates - ' . $course->title)

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Exam Dates for {{ $course->title }}</h1>

    @forelse ($dates as $d)
        <div class="border p-4 rounded mb-3 bg-white flex justify-between items-center">
            <div>
                <div class="font-semibold">{{ $d->date->format('Y-m-d') }}</div>
                <div class="text-sm text-gray-500">
                    Time: {{ $d->start_time ?? 'N/A' }} - {{ $d->end_time ?? 'N/A' }} <br>
                    Capacity: {{ $d->capacity }} | Remaining: {{ $d->remaining() }}
                </div>
            </div>
            <form method="POST" action="{{ route('student.exams.register', [$course->id, $d->id]) }}">
                @csrf
                <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded">
                    Register
                </button>
            </form>
        </div>
    @empty
        <p class="text-gray-500 text-center">No exam dates available for this course.</p>
    @endforelse
</div>
@endsection
