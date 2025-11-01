@extends('admin.layouts.app')

@section('meta')
    <title>Add Role</title>
@endsection

@section('content')
    <div class="max-w-3xl mx-auto py-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Add Role</h2>
            <a href="{{ route('admin.roles.index') }}" class="inline-block rounded bg-indigo-600 px-4 py-2 text-white font-semibold shadow hover:bg-indigo-500 transition">Back</a>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded bg-red-100 p-4 text-red-700">
                <strong>Whoops!</strong> There were some problems with your input.
                <ul class="mt-2 ml-4 list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow rounded-lg p-6">
            <form method="POST" action="{{ route('admin.roles.store') }}">
                @csrf
                <div class="grid grid-cols-1 gap-6">
                    <!-- Role Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" name="name" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('name') border-red-500 @enderror" value="{{ old('name') }}">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Permissions -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2 font-bold">Permissions</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach($permission as $value)
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="permission[]" value="{{ $value->id }}" class="rounded">
                                    <span class="text-gray-700">{{ $value->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('permission')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-x-4">
                    <a href="{{route('admin.roles.index')}}" class="rounded bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-900 shadow hover:bg-gray-200">Cancel</a>
                    <button type="submit" class="rounded bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-500">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
