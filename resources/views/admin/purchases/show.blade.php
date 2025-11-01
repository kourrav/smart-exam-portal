@extends('admin.layouts.app')

@section('title', 'Purchase Details')

@section('content')
<div class="px-4 sm:px-0 max-w-4xl">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Purchase #{{ $purchase->order_no }}</h1>
        <div class="text-sm text-gray-500">{{ $purchase->created_at->format('Y-m-d') }}</div>
    </div>

    <div class="bg-white shadow sm:rounded-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <h3 class="text-sm font-medium text-gray-700">Student</h3>
                <div class="mt-1">{{ $purchase->user->name }} ({{ $purchase->user->email }})</div>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-700">Course</h3>
                <div class="mt-1">{{ $purchase->course->title ?? '—' }}</div>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-700">Amount</h3>
                <div class="mt-1">{{ format_price($purchase->amount) }}</div>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-700">Payment</h3>
                <div class="mt-1">
                    <div>Method: {{ $purchase->payment_method ?? '—' }}</div>
                    <div>Transaction: {{ $purchase->payment_id ?? '—' }}</div>
                    <div>Status: {{ ucfirst($purchase->status) }}</div>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <a href="{{ route('admin.purchases.index') }}" class="px-3 py-2 bg-white border rounded text-gray-700">Back</a>
            <a href="{{ route('admin.students.purchases', $purchase->user) }}" class="ml-2 px-3 py-2 bg-indigo-600 text-white rounded">View Student Purchases</a>
        </div>
    </div>
</div>
@endsection
