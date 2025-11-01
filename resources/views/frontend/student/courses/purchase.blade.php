@extends('frontend.layouts.app')

@section('title', 'Purchase Course')

@section('content')
<div class="container mx-auto py-1">
    <h1 class="text-3xl font-bold text-indigo-700 mb-6">Buy Course</h1>

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-2xl font-semibold mb-3">{{ $course->title }}</h2>
        <p class="text-gray-600 mb-4">{{ $course->description }}</p>
        <p class="font-bold text-xl text-green-700 mb-6">{{ format_price($course->price) }}</p>

        <div class="flex space-x-4">
            {{-- Dummy Payment --}}
            <form action="{{ route('student.courses.buy-now', $course->id) }}" method="POST">
                @csrf
                <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded hover:bg-indigo-700">
                    Buy Now (Dummy)
                </button>
            </form>

            {{-- Stripe Payment --}}
            <form id="stripePurchaseForm" action="{{ route('student.courses.buy-stripe', $course->id) }}" method="POST">
                @csrf
                <button type="submit" class="bg-pink-600 text-white px-5 py-2 rounded hover:bg-pink-700">
                    Buy with Stripe
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('stripePurchaseForm');
    if (!form) return;
    form.addEventListener('submit', function () {
        const btn = document.getElementById('stripeBtn');
        if (btn) {
            btn.disabled = true;
            btn.innerText = 'Redirecting to payment...';
        }
    });
});
</script>
@endpush
