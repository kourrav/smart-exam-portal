@extends('frontend.layouts.app')

@section('title', $course->title)

@section('content')
<div class="container mx-auto py-1">

    {{-- 🌟 Course Hero Section --}}
    <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100">
        <div class="grid md:grid-cols-2 gap-6">
            {{-- Course Image --}}
            <div class="relative">
                @if($course->image)
                    <img src="{{ asset('storage/' . $course->image) }}" 
                         alt="{{ $course->title }}" 
                         class="w-full h-full object-cover md:h-[380px]">
                @else
                    <div class="w-full h-[380px] bg-gray-100 flex items-center justify-center text-gray-400 text-lg">
                        No Image Available
                    </div>
                @endif
            </div>

            {{-- Course Info --}}
            <div class="p-8 flex flex-col justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-3">{{ $course->title }}</h1>
                    <p class="text-gray-600 leading-relaxed mb-4">{{ $course->description }}</p>

                    <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-4">
                        @if($course->category)
                            <span class="inline-flex items-center bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full">
                                <i class="fa fa-tag mr-2"></i> {{ $course->category->name }}
                            </span>
                        @endif
                        <span class="inline-flex items-center bg-green-50 text-green-700 px-3 py-1 rounded-full">
                            <i class="fa fa-clock mr-2"></i> Duration: {{ $course->duration ?? 'N/A' }}
                        </span>
                        <span class="inline-flex items-center bg-yellow-50 text-yellow-700 px-3 py-1 rounded-full">
                            <i class="fa fa-signal mr-2"></i> Level: {{ ucfirst($course->level ?? 'Beginner') }}
                        </span>
                    </div>

                    <p class="text-2xl font-bold text-green-700 mb-6">
                        {{ format_price($course->price) }}
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('student.my-courses.exams', $course->id) }}"
                       class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium text-center transition">
                        Choose Exam Date
                    </a>
                    <a href="{{ route('student.my-courses') }}"
                       class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-medium text-center transition">
                        ← Back to My Courses
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 📚 Course Content --}}
    <div class="bg-white rounded-2xl shadow-md p-8 border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold text-gray-800 flex items-center gap-2">
                <i class="fa fa-list text-indigo-600"></i> Course Content
            </h2>
        </div>

        <div class="space-y-4">
            <div class="border border-gray-100 rounded-lg p-4 hover:bg-gray-50 transition">
                <h3 class="font-semibold text-gray-900">Introduction to the Course</h3>
                <p class="text-sm text-gray-600 mt-1">Overview, goals, and expectations.</p>
            </div>

            <div class="border border-gray-100 rounded-lg p-4 hover:bg-gray-50 transition">
                <h3 class="font-semibold text-gray-900">Lesson 1: Basic Concepts</h3>
                <p class="text-sm text-gray-600 mt-1">Understanding the foundational ideas and terminology.</p>
            </div>

            <div class="border border-gray-100 rounded-lg p-4 hover:bg-gray-50 transition">
                <h3 class="font-semibold text-gray-900">Lesson 2: Deep Dive</h3>
                <p class="text-sm text-gray-600 mt-1">Practical examples and advanced exercises.</p>
            </div>

            <div class="border border-gray-100 rounded-lg p-4 hover:bg-gray-50 transition">
                <h3 class="font-semibold text-gray-900">Final Quiz / Practice Test</h3>
                <p class="text-sm text-gray-600 mt-1">Evaluate your understanding and readiness for the exam.</p>
            </div>
        </div>
    </div>

    {{-- 🔢 Optional Progress Section --}}
    <div class="bg-white rounded-2xl shadow-md p-8 border border-gray-100">
        <h2 class="text-2xl font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa fa-chart-line text-indigo-600"></i> Your Progress
        </h2>

        <div class="w-full bg-gray-100 rounded-full h-4 overflow-hidden">
            <div class="bg-indigo-600 h-4 rounded-full" style="width: 40%;"></div>
        </div>
        <p class="text-sm text-gray-500 mt-2">You’ve completed <b>40%</b> of the course. Keep going!</p>
    </div>

</div>
@endsection
