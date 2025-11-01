@extends('admin.layouts.app')

@section('title', 'Roles')

@section('content')
<div class="px-4 sm:px-0">
    <div class="sm:flex sm:items-center sm:justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Admin Roles</h1>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('admin.roles.create') }}" 
               class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                <i class="fas fa-plus mr-2"></i> Add Role
            </a>
        </div>
    </div>
    <!-- Roles Table Container -->
    <div id="roles-data" class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-40">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($roles as $key => $role)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ ucfirst($role->name) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 flex space-x-4">
                            <a href="{{ route('admin.roles.show', $role->id) }}" title="View Role" class="text-indigo-600 hover:text-indigo-900">
                                <i class="fa fa-eye" aria-hidden="true"></i>
                            </a>
                            @can('role-edit')
                                <a href="{{ route('admin.roles.edit', $role->id) }}" title="Edit Role" class="text-green-600 hover:text-green-900">
                                    <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                </a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">Record not found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4 px-6">
            {!! $roles->links() !!}
        </div>
    </div>
</div>
@endsection
