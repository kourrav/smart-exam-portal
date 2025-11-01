@extends('admin.layouts.app')

@section('title', 'Manage Exam Dates')

@section('content')
<div class="p-6">
    <h1 class="text-3xl font-bold text-indigo-700 mb-8">🗓️ Manage Exam Dates</h1>

    {{-- Add New Exam Date --}}
    <div class="bg-white rounded-xl shadow p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Add New Exam Date</h2>
        <form method="POST" action="{{ route('admin.exam.store') }}" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @csrf

            <div>
                <label class="text-sm font-medium text-gray-700">Select Course</label>
                <select name="course_id" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700">Date</label>
                <input type="date" name="date" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700">Start Time</label>
                <input type="time" name="start_time" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700">End Time</label>
                <input type="time" name="end_time" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700">Capacity</label>
                <input type="number" name="capacity" min="1" class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>

            <div class="flex items-end">
                <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 font-semibold">
                    Add Exam Date
                </button>
            </div>
        </form>
    </div>

    {{-- Course-wise Exam Dates --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">📘 Course-wise Exam Dates</h2>

        @forelse($courses as $course)
            <div x-data="{ open: false }" class="border-b border-gray-200 mb-4 pb-4">
                <button @click="open = !open" class="flex justify-between w-full text-left text-lg font-semibold text-indigo-700">
                    {{ $course->title }}
                    <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div x-show="open" class="mt-3 overflow-x-auto transition-all duration-300">
                    @if($course->examDates->count())
                        <table class="min-w-full text-sm border border-gray-200 mt-3">
                            <thead class="bg-gray-100 text-gray-700 font-semibold">
                                <tr>
                                    <th class="px-4 py-2 border">Date</th>
                                    <th class="px-4 py-2 border">Time</th>
                                    <th class="px-4 py-2 border">Capacity</th>
                                    <th class="px-4 py-2 border">Registered</th>
                                    <th class="px-4 py-2 border">Remaining</th>
                                    <th class="px-4 py-2 border">Status</th>
                                    <th class="px-4 py-2 border text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($course->examDates as $exam)
                                    <tr class="text-gray-700">
                                        <td class="px-4 py-2 border">{{ $exam->date->format('d M Y') }}</td>
                                        <td class="px-4 py-2 border">{{ $exam->start_time }} - {{ $exam->end_time }}</td>
                                        <td class="px-4 py-2 border text-center">{{ $exam->capacity }}</td>
                                        <td class="px-4 py-2 border text-center">{{ $exam->registrations->count() }}</td>
                                        <td class="px-4 py-2 border text-center">{{ $exam->remaining() }}</td>
                                        <td class="px-4 py-2 border text-center">
                                            <span class="px-2 py-1 text-xs rounded-full {{ $exam->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                                                {{ $exam->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2 border text-center space-x-2">     
                                        <a href="{{ route('admin.exam.students', $exam->id) }}" 
                                        class="text-indigo-600 hover:underline">
                                        <i class="fas fa-eye"></i>  Students
                                        </a>                                       
                                            <button type="button"
                                                class="confirm-exam-toggle text-red-600 hover:underline"
                                                data-url="{{ route('admin.exam.toggle', $exam->id) }}">
                                                Toggle
                                            </button>

                                            <button type="button"
                                                class="confirm-exam-delete text-red-600 hover:underline"
                                                data-url="{{ route('admin.exam.destroy', $exam->id) }}">
                                                <i class="fas fa-trash"></i> 
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-500 mt-2">No exam dates assigned yet.</p>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-gray-500">No courses available.</p>
        @endforelse
    </div>
</div>
@endsection
