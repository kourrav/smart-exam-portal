@section('meta')
    <title>Roles</title>
@endsection

<div class="overflow-x-auto bg-white rounded-lg shadow p-4">
    <table class="min-w-full table-auto">
        <thead class="bg-indigo-600 text-white">
            <tr>
                <th class="px-4 py-2 text-left text-sm font-medium uppercase">No</th>
                <th class="px-4 py-2 text-left text-sm font-medium uppercase">Name</th>
                <th class="px-4 py-2 text-left text-sm font-medium uppercase w-40">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse ($roles as $key => $role)
                <tr>
                    <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-700">{{ $loop->iteration }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-700">{{ ucfirst($role->name) }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-700 flex space-x-4">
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
                    <td colspan="3" class="px-4 py-2 text-center text-gray-500">Record not found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-4">
        {!! $roles->links() !!}
    </div>
</div>
