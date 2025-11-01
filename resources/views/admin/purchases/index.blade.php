@extends('admin.layouts.app')

@section('title', 'Purchases')

@section('content')
<div class="px-4 sm:px-0">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-900">Purchases</h1>
    </div>

    <div class="bg-white shadow sm:rounded-lg p-4 mb-4">
        <form method="GET" action="{{ route('admin.purchases.index') }}" class="flex gap-3 items-center">
            <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Search order or student..." class="px-3 py-2 border rounded-md">
            <select name="status" class="px-3 py-2 border rounded-md">
                <option value="">All statuses</option>
                <option value="paid" {{ (request('status') == 'paid') ? 'selected' : '' }}>Paid</option>
                <option value="pending" {{ (request('status') == 'pending') ? 'selected' : '' }}>Pending</option>
                <option value="failed" {{ (request('status') == 'failed') ? 'selected' : '' }}>Failed</option>
            </select>
            <button class="px-3 py-2 bg-indigo-600 text-white rounded">Filter</button>
        </form>
    </div>

    <div class="bg-white shadow sm:rounded-lg">
        <div class="p-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="text-left">
                        <th class="px-4 py-2">#</th>
                        <th class="px-4 py-2">Order No</th>
                        <th class="px-4 py-2">Student</th>
                        <th class="px-4 py-2">Course</th>
                        <th class="px-4 py-2">Amount</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($purchases as $p)
                        <tr>
                            <td class="px-4 py-3">{{ $p->id }}</td>
                            <td class="px-4 py-3 font-mono">{{ $p->order_no }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.students.purchases', $p->user) }}" class="text-indigo-600 hover:underline">
                                    {{ $p->user->name }}
                                </a>
                                <div class="text-xs text-gray-500">{{ $p->user->email }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $p->course?->title ?? '—' }}</td>
                            <td class="px-4 py-3">{{ format_price($p->amount) }}</td>
                            <td class="px-4 py-3">{{ ucfirst($p->status) }}</td>
                            <td class="px-4 py-3">{{ $p->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.purchases.show', $p) }}" class="text-sm text-indigo-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-6 text-center text-sm text-gray-500">No purchases found.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $purchases->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
