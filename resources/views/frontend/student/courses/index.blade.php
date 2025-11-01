@extends('frontend.layouts.app')

@section('title', 'My Courses')

@section('content')
<div class="container mx-auto py-1">

    {{-- 🌟 Purchased Courses --}}
    <div>
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5h18M9 3v2m6-2v2M4 9h16v11H4z" />
                </svg>
                My Purchased Courses
            </h2>
        </div>

        @if($purchasedCourses->count())
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($purchasedCourses as $course)
                    <div class="group bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                        @if($course->image)
                            <img src="{{ asset('storage/' . $course->image) }}" 
                                 alt="{{ $course->title }}" 
                                 class="h-44 w-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="h-44 bg-gray-100 flex items-center justify-center text-gray-400">No Image</div>
                        @endif

                        <div class="p-5 space-y-2">
                            <h3 class="text-lg font-semibold text-gray-900 group-hover:text-indigo-700 transition">
                                {{ $course->title }}
                            </h3>
                            <p class="text-xs text-gray-500">{{ $course->category?->name ?? 'Uncategorized' }}</p>
                            <p class="text-sm text-gray-600">{{ Str::limit($course->description, 100) }}</p>

                            <p class="text-lg font-bold text-green-600 mt-2">{{ format_price($course->price) }}</p>

                            <div class="flex gap-2 mt-4">
                                <a href="{{ route('student.my-courses.view', $course->id) }}"
                                   class="flex-1 text-center bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 text-sm font-medium transition">
                                   View Course
                                </a>

                                <a href="{{ route('student.my-courses.exams', $course->id) }}"
                                   class="flex-1 text-center bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm font-medium transition">
                                   Choose Exam Date
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white p-10 text-center rounded-xl border border-gray-100 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M12 14l9-5-9-5-9 5 9 5zm0 7l9-5-9-5-9 5 9 5z" />
                </svg>
                <p class="text-gray-500 text-lg">You haven’t purchased any courses yet.</p>
                <a href="{{ route('student.courses.purchase', 1) }}" class="mt-3 inline-block text-indigo-600 hover:text-indigo-700 font-medium text-sm">
                    Browse available courses →
                </a>
            </div>
        @endif
    </div>

    {{-- 🧠 Available Courses --}}
    <div>
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v13a1 1 0 01-1 1h-5l-3 3-3-3H4a1 1 0 01-1-1V4z" />
                </svg>
                Available Courses
            </h2>
        </div>

        @if($availableCourses->count())
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($availableCourses as $course)
                    <div class="group bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                        @if($course->image)
                            <img src="{{ asset('storage/' . $course->image) }}" 
                                 alt="{{ $course->title }}" 
                                 class="h-44 w-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="h-44 bg-gray-100 flex items-center justify-center text-gray-400">No Image</div>
                        @endif

                        <div class="p-5 space-y-2">
                            <h3 class="text-lg font-semibold text-gray-900 group-hover:text-green-700 transition">
                                {{ $course->title }}
                            </h3>
                            <p class="text-xs text-gray-500">{{ $course->category?->name ?? 'Uncategorized' }}</p>
                            <p class="text-sm text-gray-600">{{ Str::limit($course->description, 100) }}</p>

                            <p class="text-lg font-bold text-green-600 mt-2">{{ format_price($course->price) }}</p>  
                            <div class="flex gap-2 mt-4">
                                <a href="{{ route('student.all.courses.show', $course->slug) }}"
                                   class="flex-1 text-center bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 text-sm font-medium transition">
                                   View Course
                                </a>

                                <a href="{{ route('student.courses.purchase', $course->id) }}"
                                   class="flex-1 text-center bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm font-medium transition">
                                   Buy Now
                                </a>
                            </div>                          
                            
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white p-10 text-center rounded-xl border border-gray-100 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-green-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M12 4v16m8-8H4" />
                </svg>
                <p class="text-gray-500 text-lg">All courses are already purchased 🎉</p>
            </div>
        @endif
    </div>
</div>
@endsection
