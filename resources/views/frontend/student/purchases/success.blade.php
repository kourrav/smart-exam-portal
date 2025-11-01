@extends('frontend.layouts.app')

@section('title', 'Payment Successful')

@section('content')
<div class="container mx-auto py-8">
    <div class="bg-white shadow-lg rounded-lg p-6 text-center">
        <h1 class="text-3xl font-bold text-green-600 mb-3">🎉 Payment Successful!</h1>
        <p class="text-gray-700 mb-6">Thank you, {{ auth()->user()->name }}! Your payment for <strong>{{ $course->title }}</strong> has been confirmed.</p>

        <div class="border-t border-gray-200 pt-4 text-left max-w-lg mx-auto">
            <p><strong>Order No:</strong> {{ $purchase->order_no }}</p>
            <p><strong>Amount:</strong> ₹{{ number_format($purchase->amount, 2) }}</p>
            <p><strong>Status:</strong> <span class="text-green-600 font-semibold">Paid</span></p>
            <p><strong>Date:</strong> {{ $purchase->paid_at->format('d M Y, h:i A') }}</p>
        </div>

        <div class="mt-6 flex justify-center gap-4">
            <a href="{{ route('student.my-courses') }}" class="bg-indigo-600 text-white px-5 py-2 rounded hover:bg-indigo-700">
                Go to My Courses
            </a>
            <a href="{{ route('student.my-purchases') }}" class="bg-gray-200 text-gray-800 px-5 py-2 rounded hover:bg-gray-300">
                View Purchases
            </a>
        </div>
    </div>
</div>
@endsection
