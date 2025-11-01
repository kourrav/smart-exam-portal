@extends('admin.layouts.app')

@section('title', 'Courses')

@section('content')
<div class="px-4 sm:px-0">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-900">Courses</h1>
        <a href="{{ route('admin.courses.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Create Course</a>
    </div>  

    <div class="bg-white shadow sm:rounded-lg p-4 mb-4">
        <form method="GET" action="{{ route('admin.courses.index') }}" class="flex flex-wrap gap-3 items-center">
            <div>
                <input type="text" name="q" value="{{ old('q', $q) }}" placeholder="Search title..." class="rounded border-gray-300 shadow-sm px-3 py-2">
            </div>

            <div>
                <select name="category_id" class="rounded border-gray-300 shadow-sm px-3 py-2">
                    <option value="">All categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (int)$category_id === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <button type="submit" class="rounded bg-indigo-600 text-white px-3 py-2 text-sm">Filter</button>
                <a href="{{ route('admin.courses.index') }}" class="ml-2 text-sm text-gray-600 hover:underline">Reset</a>
            </div>
        </form>
    </div>

    <div class="bg-white shadow sm:rounded-lg">
        <div class="p-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="text-left">
                        <th class="px-4 py-2">#</th>
                        <th class="px-4 py-2">Course ID</th>
                        <th class="px-4 py-2">Title</th>
                        <th class="px-4 py-2">Price</th>
                        <th class="px-4 py-2">Category</th>
                        <th class="px-4 py-2">Image</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($courses as $course)
                        <tr>
                            <td class="px-4 py-3">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-mono">{{ $course->course_id }}</td>
                            <td class="px-4 py-3">{{ $course->title }}</td>
                            <td class="px-4 py-3">{{ number_format($course->price, 2) }}</td>
                            <td class="px-4 py-3">{{ $course->category?->name ?? '—' }}</td>
                            <td class="px-4 py-3">
                                @if($course->image)
                                    <img src="{{ asset('storage/' . $course->image) }}" alt="" class="h-12 w-auto rounded">
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($course->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-sm font-medium bg-green-100 text-green-800">Active</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-sm font-medium bg-red-100 text-red-800">Disabled</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 space-x-2">
                                <a href="{{ route('admin.courses.show', $course) }}" class="text-sm text-gray-700 hover:underline"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('admin.courses.edit', $course) }}" class="text-sm text-indigo-600 hover:underline"><i class="fas fa-edit"></i></a>

                                <form action="{{ route('admin.courses.toggle', $course) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="button"
                                        class="course-toggle-btn text-sm text-yellow-600 hover:underline flex items-center gap-2"
                                        data-url="{{ route('admin.courses.toggle', $course) }}"
                                        data-id="{{ $course->id }}">
                                        @if($course->is_active)
                                            <i class="fas fa-toggle-on mr-1"></i> 
                                        @else
                                            <i class="fas fa-toggle-off mr-1"></i> 
                                        @endif
                                    </button>

                                </form>

                                <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" class="inline" >
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete-course-form text-sm text-red-600 hover:underline" type="button"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $courses->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
