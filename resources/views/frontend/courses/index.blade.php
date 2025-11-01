@extends('frontend.layouts.app')

@section('title', 'Courses')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-semibold text-gray-800">All Courses</h2>
        <form method="GET" action="{{ route('student.all.courses') }}" class="flex items-center gap-2">
            <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Search courses..."
                class="px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <button class="px-3 py-2 bg-indigo-600 text-white rounded">Search</button>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($courses as $course)
            <div class="bg-white rounded-lg shadow p-4">
                @if($course->image)
                    <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}" class="h-40 w-full object-cover rounded mb-3">
                @endif
                <h3 class="text-lg font-semibold">{{ $course->title }}</h3>
                <div class="text-xs text-gray-500 mb-2">{{ $course->category?->name ?? '' }}</div>
                <p class="text-sm text-gray-700 mb-3">{{ \Illuminate\Support\Str::limit(strip_tags($course->description), 120) }}</p>
                <div class="flex items-center justify-between">
                    <div class="text-lg font-bold">{{ number_format($course->price,2) }} {{ $course->currency ?? 'USD' }}</div>
                    <a href="{{ route('student.all.courses.show', $course->slug) }}" class="px-3 py-1 bg-indigo-600 text-white rounded">View</a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $courses->links() }}
    </div>
</div>

@endsection
