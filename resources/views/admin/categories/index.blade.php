@extends('admin.layouts.app')

@section('title', 'Categories')

@section('content')
<div class="px-4 sm:px-0">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-900">Categories</h1>
        <a href="{{ route('admin.categories.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Create Category</a>
    </div>



    <div class="bg-white shadow sm:rounded-lg">
        <div class="p-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="text-left">
                        <th class="px-4 py-2">#</th>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Slug</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Created</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($categories as $category)
                        <tr>
                            <td class="px-4 py-3">{{ $category->id }}</td>
                            <td class="px-4 py-3">{{ $category->name }}</td>
                            <td class="px-4 py-3">{{ $category->slug }}</td>
                            <td class="px-4 py-3">
                                @if($category->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-sm font-medium bg-green-100 text-green-800">Active</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-sm font-medium bg-red-100 text-red-800">Disabled</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $category->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3 space-x-2">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="text-sm text-indigo-600 hover:underline"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.categories.toggle', $category) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="text-sm text-yellow-600 hover:underline" type="submit">
                                        @if($category->is_active)
                                            <i class="fas fa-toggle-on mr-1"></i> 
                                        @else
                                            <i class="fas fa-toggle-off mr-1"></i> 
                                        @endif
                                    </button>
                                </form>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Delete this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-sm text-red-600 hover:underline" type="submit"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
