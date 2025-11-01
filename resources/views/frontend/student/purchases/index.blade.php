@extends('frontend.layouts.app')

@section('title', 'My Purchases')

@section('content')
<div class="container mx-auto py-1">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-extrabold text-gray-800 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M3 3h18M3 7h18M5 11h14l1 9H4l1-9z" />
            </svg>
            My Purchases
        </h2>
    </div>

    <div class="space-y-6">
        @forelse($purchases as $purchase)
            <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 flex gap-5 items-start">
                {{-- Course Image --}}
                <div class="w-32 flex-shrink-0">
                    @if($purchase->course && $purchase->course->image)
                        <img src="{{ asset('storage/' . $purchase->course->image) }}" 
                             alt="{{ $purchase->course->title }}" 
                             class="w-full h-24 object-cover rounded-xl">
                    @else
                        <div class="w-full h-24 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 text-sm">
                            No Image
                        </div>
                    @endif
                </div>

                {{-- Purchase Details --}}
                <div class="flex-1 space-y-2">
                    <div class="flex justify-between flex-wrap gap-3">
                        <div>
                            <a href="{{ route('student.all.courses.show', $purchase->course->slug) }}" 
                               class="text-lg font-semibold text-indigo-700 hover:underline">
                                {{ $purchase->course->title }}
                            </a>
                            <div class="text-xs text-gray-500 mt-1">
                                {{ $purchase->course->category?->name ?? 'Uncategorized' }}
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-base font-bold text-gray-800">
                                {{ format_price($purchase->amount) }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ ucfirst($purchase->status) }}
                                @if($purchase->paid_at)
                                    • {{ $purchase->paid_at->format('F j, Y') }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ \Illuminate\Support\Str::limit(strip_tags($purchase->course->description ?? ''), 150) }}
                    </p>

                    <div class="pt-3 border-t border-gray-100 flex justify-between items-center">
                        <a href="{{ route('student.my-purchases.show', $purchase) }}" 
                           class="text-sm text-indigo-600 hover:text-indigo-700 font-medium flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m0 0l3-3m-3 3l3 3" />
                            </svg>
                            View Purchase
                        </a>

                        <div class="text-xs text-gray-400">
                            Purchase ID: #{{ $purchase->id }}
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center bg-white py-12 rounded-xl shadow-sm border border-gray-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M3 3h18M3 7h18M5 11h14l1 9H4l1-9z" />
                </svg>
                <p class="text-gray-500 text-lg">You have no purchases yet.</p>
                <a href="{{ route('student.my-courses') }}" class="mt-4 inline-block text-indigo-600 hover:text-indigo-700 text-sm font-medium">
                    Browse available courses →
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $purchases->links() }}
    </div>
</div>
@endsection
