@extends('frontend.layouts.app')

@section('title', 'My Exams')

@section('content')
<div class="container mx-auto py-1">
    <h1 class="text-3xl font-extrabold text-gray-800 mb-8 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m2 0a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        My Exam Registrations
    </h1>

    @forelse ($registrations as $reg)
        <div class="bg-white shadow-md rounded-2xl p-6 mb-5 border border-gray-100 hover:shadow-lg transition-all duration-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-1">{{ $reg->examDate->course->title }}</h2>
                    <p class="text-sm text-gray-500">Course ID: {{ $reg->examDate->course->id }}</p>
                </div>
                <div class="mt-3 sm:mt-0">
                    <span class="inline-block px-3 py-1 text-sm font-medium rounded-full 
                        {{ $reg->status === 'registered' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                        {{ ucfirst($reg->status) }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-5 text-sm text-gray-700">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10m-10 4h6m2 4H6a2 2 0 01-2-2V7a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2z" />
                    </svg>
                    <span><strong>Date:</strong> {{ $reg->examDate->date->format('F j, Y') }}</span>
                </div>

                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span><strong>Time:</strong> {{ $reg->examDate->start_time ?? 'N/A' }} – {{ $reg->examDate->end_time ?? 'N/A' }}</span>
                </div>

                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16.5 10.5l-4.5 4.5m0 0l-4.5-4.5m4.5 4.5V3" />
                    </svg>
                    <span><strong>Registered On:</strong> {{ $reg->created_at->format('F j, Y') }}</span>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                @if($reg->examDate->date->isFuture())
                <button
                    class="view-details bg-indigo-600 text-white px-4 py-2 text-sm rounded-lg hover:bg-indigo-700 transition-colors duration-150"
                    data-course="{{ $reg->examDate->course->title }}"
                    data-date="{{ $reg->examDate->date->format('F j, Y') }}"
                    data-time="{{ $reg->examDate->start_time }} – {{ $reg->examDate->end_time }}"
                    data-status="{{ ucfirst($reg->status) }}"
                    data-registered="{{ $reg->created_at->format('F j, Y g:i A') }}"
                    data-mode="{{ $reg->examDate->mode ?? 'Online' }}"
                    data-center="{{ $reg->examDate->exam_center ?? 'Main Campus Hall' }}"
                    data-remaining="{{ $reg->examDate->capacity - $reg->examDate->registrations()->count() }}">
                    View Details
                </button>
                @else
                    <button
                        class="bg-gray-300 text-gray-700 px-4 py-2 text-sm rounded-lg cursor-not-allowed">
                        Completed
                    </button>
                @endif
            </div>
        </div>
    @empty
        <div class="text-center bg-white py-12 rounded-xl shadow-sm border border-gray-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-gray-500 text-lg">You haven’t registered for any exams yet.</p>
            <a href="{{ route('student.my-courses') }}" class="mt-4 inline-block text-indigo-600 hover:text-indigo-700 text-sm font-medium">
                Browse available courses →
            </a>
        </div>
    @endforelse
</div>

{{-- JS --}}
@endsection
