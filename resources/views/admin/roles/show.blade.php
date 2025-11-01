@extends('admin.layouts.app')

@section('meta')
    <title>Role Details</title>
@endsection

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Role Details</h2>
        <a href="{{ route('admin.roles.index') }}" class="inline-block rounded bg-indigo-600 px-4 py-2 text-white font-semibold shadow hover:bg-indigo-500 transition">
            Back
        </a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="mb-6">
            <h3 class="text-lg font-medium text-gray-700 mb-2">Name</h3>
            <p class="text-gray-900">{{ ucfirst($role->name) }}</p>
        </div>

        <div>
            <h3 class="text-lg font-medium text-gray-700 mb-4">Permissions</h3>
            @if(!empty($rolePermissions))
                <div class="flex flex-wrap gap-2">
                    @foreach($rolePermissions as $permission)
                    <span class="inline-block bg-green-100 text-green-800 text-sm px-3 py-1 rounded-full">
                        {{ $permission->name }}
                    </span>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">No permissions assigned.</p>
            @endif
        </div>
    </div>
</div>
@endsection
