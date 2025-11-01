@extends('frontend.layouts.app')

@section('title', 'Purchase - ' . ($purchase->course->title ?? 'Purchase'))

@section('content')
<div class="container mx-auto py-1">
    <div class="bg-white rounded-2xl shadow-md hover:shadow-lg transition p-8 max-w-4xl mx-auto">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Course Thumbnail -->
            <div class="md:w-48 flex-shrink-0">
                @if($purchase->course && $purchase->course->image)
                    <img src="{{ asset('storage/' . $purchase->course->image) }}" 
                         alt="{{ $purchase->course->title }}" 
                         class="w-full h-40 object-cover rounded-lg border">
                @else
                    <div class="w-full h-40 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                        No Image
                    </div>
                @endif
            </div>

            <!-- Purchase Details -->
            <div class="flex-1">
                <div class="flex justify-between items-start">
                    <h1 class="text-2xl font-bold text-indigo-700">
                        {{ $purchase->course->title ?? 'Course' }}
                    </h1>
                    <span class="px-3 py-1 text-xs rounded-full 
                        {{ $purchase->status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ ucfirst($purchase->status) }}
                    </span>
                </div>

                <p class="text-sm text-gray-500 mt-1">Order No: <strong>{{ $purchase->order_no }}</strong></p>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500 font-medium">Amount</p>
                        <p class="text-gray-900 font-semibold">{{ format_price($purchase->amount) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 font-medium">Payment Method</p>
                        <p class="text-gray-900">{{ ucfirst($purchase->payment_method) ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 font-medium">Transaction ID</p>
                        <p class="text-gray-900">{{ $purchase->payment_id ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 font-medium">Payment Status</p>
                        <p class="text-gray-900">{{ ucfirst($purchase->status) }}</p>
                    </div>
                    @if($purchase->paid_at)
                        <div>
                            <p class="text-gray-500 font-medium">Paid At</p>
                            <p class="text-gray-900">{{ $purchase->paid_at->format('M d, Y H:i') }}</p>
                        </div>
                    @endif
                </div>

                <div class="mt-6 border-t pt-4">
                    <p class="text-gray-600 text-sm leading-relaxed">
                        {{ \Illuminate\Support\Str::limit(strip_tags($purchase->course->description ?? 'No description available.'), 250) }}
                    </p>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('student.my-purchases') }}" 
                       class="inline-flex items-center px-5 py-2 text-sm font-medium rounded-lg border text-gray-700 hover:bg-gray-50 transition">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Purchases
                    </a>

                    @if($purchase->status === 'paid' && $purchase->course)
                        <a href="{{ route('student.my-courses.view', $purchase->course->id) }}"
                           class="inline-flex items-center px-5 py-2 text-sm font-medium rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition">
                            <i class="fas fa-book-open mr-2"></i> View Course
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
