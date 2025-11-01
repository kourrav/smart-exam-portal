@extends('frontend.layouts.app')

@section('title', $course->title)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-2">{{ $course->title }}</h1>
        <div class="text-sm text-gray-500 mb-4">{{ $course->category?->name ?? '' }}</div>

        @if($course->image)
            <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}" class="w-full h-64 object-cover rounded mb-4">
        @endif

        <div class="prose mb-6">
            {!! nl2br(e($course->description)) !!}
        </div>
    </div>

    <aside class="bg-white p-6 rounded shadow">
        <div class="mb-4">
            <div class="text-sm text-gray-500">Price</div>
            <div class="text-xl font-bold">{{ number_format($course->price,2) }} {{ $course->currency ?? 'USD' }}</div>
        </div>

        @php
            $owns = auth()->check() && (
                auth()->user()->courses()->where('courses.id', $course->id)->exists()
                || \App\Models\Purchase::where('user_id', auth()->id())->where('course_id', $course->id)->where('status', 'paid')->exists()
            );
        @endphp

        <div class="space-y-3">
            @auth
                @if($owns)
                    <a href="{{ route('student.all.courses.show', $course->slug) }}" class="w-full inline-block px-4 py-2 bg-gray-200 text-gray-800 rounded text-center">View Course</a>
                    <a href="{{ route('student.my-purchases') }}" class="w-full inline-block px-4 py-2 border border-gray-300 text-gray-700 rounded text-center mt-2">My Purchases</a>
                @else
                <form id="stripePurchaseForm" action="{{ route('student.courses.buy-stripe', $course->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Buy with Card (Stripe)</button>
                    </form>

                    <form action="{{ route('student.courses.buy-now', $course->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Buy Now (Dummy)</button>
                    </form>

                    
                @endif
            @else
                <a href="{{ route('student.login') }}" class="w-full inline-block px-4 py-2 bg-indigo-600 text-white rounded text-center">Login to Buy</a>
            @endauth
        </div>
    </aside>
</div>
@endsection
