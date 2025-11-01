@extends('admin.layouts.app')

@section('title', 'Students for Exam - ' . $exam->date->format('d M Y'))

@section('content')
<div class="p-6 bg-white rounded-xl shadow">
    <h1 class="text-2xl font-bold text-indigo-700 mb-4">
        Students for {{ $exam->course->title }} — {{ $exam->date->format('d M Y') }}
    </h1>

    <p class="text-gray-600 mb-3">
        Capacity: {{ $exam->capacity }} | Registered: {{ $exam->students->count() }} | Remaining: {{ $exam->remaining() }}
    </p>

    @if($exam->students->count())
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 border">#</th>
                    <th class="px-4 py-2 border">Name</th>
                    <th class="px-4 py-2 border">Email</th>
                    <th class="px-4 py-2 border">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($exam->students as $index => $student)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $index + 1 }}</td>
                        <td class="px-4 py-2">{{ $student->name }}</td>
                        <td class="px-4 py-2">{{ $student->email }}</td>
                        <td class="px-4 py-2">{{ ucfirst($student->pivot->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-gray-500">No students have registered for this exam date yet.</p>
    @endif
</div>
@endsection
