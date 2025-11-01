@extends('admin.layouts.app')

@section('title', 'Add Exam Date')

@section('content')
<div class="px-4 sm:px-0 max-w-2xl">
    <div class="bg-white p-6 rounded shadow">
        <form action="{{ route('admin.courses.exams.store', $course) }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Date</label>
                    <input type="date" name="date" required class="mt-1 block w-full rounded border-gray-300 p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Start Time</label>
                    <input type="time" name="start_time" class="mt-1 block w-full rounded border-gray-300 p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">End Time</label>
                    <input type="time" name="end_time" class="mt-1 block w-full rounded border-gray-300 p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Capacity</label>
                    <input type="number" name="capacity" min="1" value="100" class="mt-1 block w-48 rounded border-gray-300 p-2">
                </div>
            </div>

            <div class="mt-4">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded">Create Date</button>
                <a href="{{ route('admin.courses.exams.index', $course) }}" class="ml-2 px-3 py-2 bg-white border rounded">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
