@extends('admin.layouts.app')

@section('title', 'Student Purchases - ' . $student->name)

@section('content')
<div class="px-4 sm:px-0">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">{{ $student->name }}</h1>
            <div class="text-sm text-gray-500">{{ $student->email }}</div>
        </div>
        <a href="{{ route('admin.purchases.index') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Back</a>
    </div>

    <div class="bg-white shadow sm:rounded-lg p-6">
        <h3 class="text-sm font-medium text-gray-700 mb-3">Purchases</h3>
        <div class="space-y-3">
            @forelse($purchases as $p)
                <div class="border p-3 rounded flex justify-between items-center">
                    <div>
                        <div class="font-semibold">{{ $p->course?->title ?? '—' }}</div>
                        <div class="text-xs text-gray-500">{{ $p->order_no }} • {{ ucfirst($p->status) }}</div>
                    </div>
                    <div class="text-right">
                        <div>{{ format_price($p->amount) }}</div>
                        <div class="text-xs text-gray-500">{{ $p->created_at->format('Y-m-d') }}</div>
                    </div>
                </div>
            @empty
                <div class="text-sm text-gray-500">No purchases found for this student.</div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $purchases->links() }}
        </div>
    </div>
</div>
@endsection
