@extends('frontend.layouts.app')

@section('title', 'Choose Exam Date')

@section('content')
<div class="container mx-auto py-1">
    <div class="bg-white p-8 rounded-2xl shadow-lg">
        <div class="flex items-center justify-between mb-8 border-b pb-4">
            <h1 class="text-3xl font-bold text-indigo-700">
                📅 Choose Exam Date for <span class="text-gray-800">{{ $course->title }}</span>
            </h1>
            <a href="{{ route('student.my-courses', $course->id) }}"
               class="text-sm text-indigo-600 hover:text-indigo-800 font-medium transition">
                ← Back to Course
            </a>
        </div>

        @if($examDates->count())
            <form id="examForm"
                  data-register-url="{{ route('student.exams.register', $course->id) }}"
                  data-csrf="{{ csrf_token() }}"
                  method="POST"
                  class="space-y-6">
                @csrf

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($examDates as $date)
                        @php
                            $isFull = $date->registrations->count() >= $date->capacity;
                            $remaining = $date->remaining();
                        @endphp

                        <label class="block rounded-xl border p-5 bg-gray-50 hover:bg-indigo-50 hover:shadow-md transition cursor-pointer relative {{ $isFull ? 'opacity-70 cursor-not-allowed' : '' }}">
                            <div class="flex items-start space-x-3">
                                <input type="radio"
                                       name="exam_date_id"
                                       value="{{ $date->id }}"
                                       class="mt-1 text-indigo-600 focus:ring-indigo-500"
                                       {{ $isFull ? 'disabled' : '' }}>

                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800">
                                        {{ \Carbon\Carbon::parse($date->date)->format('l, F j, Y') }}
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-1">
                                        🕒 {{ \Carbon\Carbon::parse($date->start_time)->format('g:i A') }}
                                        – {{ \Carbon\Carbon::parse($date->end_time)->format('g:i A') }}
                                    </p>
                                    <div class="mt-3">
                                        @if($isFull)
                                            <span class="bg-red-100 text-red-700 text-xs font-semibold px-2 py-1 rounded">Full</span>
                                        @else
                                            <div class="text-sm text-gray-700">
                                                Capacity: <span class="font-semibold">{{ $date->capacity }}</span> |
                                                Registered: <span class="font-semibold">{{ $date->registrations->count() }}</span> |
                                                Remaining: <span class="font-semibold text-green-600">{{ $remaining }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if(!$isFull)
                                <div class="absolute top-2 right-2">
                                    <span class="text-xs bg-green-100 text-green-700 font-medium px-2 py-1 rounded">
                                        {{ $remaining }} Seats Left
                                    </span>
                                </div>
                            @endif
                        </label>
                    @endforeach
                </div>

                <div class="flex items-center space-x-3 pt-4 border-t">
                    <button type="submit"
                            id="submitExamDate"
                            class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 transition font-medium flex items-center">
                        <svg id="loadingSpinner" class="hidden animate-spin h-5 w-5 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        Confirm Exam Date
                    </button>

                    <a href="{{ route('student.my-courses', $course->id) }}"
                       class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 font-medium transition">
                        Cancel
                    </a>
                </div>
            </form>
        @else
            <div class="text-center py-10 text-gray-500">
                <p class="text-lg">No available exam dates yet 😔</p>
                <p class="text-sm mt-2">Please check back later. New exam dates are added regularly.</p>
            </div>
        @endif
    </div>
</div>
@endsection
