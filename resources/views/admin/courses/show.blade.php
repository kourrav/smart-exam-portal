@extends('admin.layouts.app')

@section('title', 'Course Details')

@section('content')
<div class="px-4 sm:px-0">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-900">{{ $course->title }}</h1>
        <div class="text-sm text-gray-500">{{ $course->course_id }}</div>
    </div>

    <div class="bg-white shadow sm:rounded-lg p-6 max-w-3xl">
        <div class="mb-4">
            @if($course->image)
                <img src="{{ asset('storage/' . $course->image) }}" alt="" class="w-full rounded">
            @endif
        </div>

        <div class="mb-4">
            <h3 class="text-sm font-semibold text-gray-700">Category</h3>
            <div class="mt-1 text-gray-800">{{ $course->category?->name ?? '—' }}</div>
        </div>
        <div class="mb-4">
            <h3 class="text-sm font-semibold text-gray-700">Price</h3>
            <div class="mt-1 text-gray-800">{{ number_format($course->price, 2) }}</div>
        </div>


        <div class="mb-4">
            <h3 class="text-sm font-semibold text-gray-700">Description</h3>
            <div class="mt-1 text-gray-800">{!! nl2br(e($course->description)) !!}</div>
        </div>

        <div class="mb-4">
            <h3 class="text-sm font-semibold text-gray-700">Status</h3>
            <div class="mt-1">
                @if($course->is_active)
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-sm font-medium bg-green-100 text-green-800">Active</span>
                @else
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-sm font-medium bg-red-100 text-red-800">Disabled</span>
                @endif
            </div>
        </div>

        <div class="flex justify-end gap-x-3">
            <a href="{{ route('admin.courses.edit', $course) }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Edit</a>
            <a href="{{ route('admin.courses.index') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Back</a>
        </div>
    </div>
</div>
@endsection
