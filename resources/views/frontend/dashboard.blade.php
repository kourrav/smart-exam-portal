@extends('frontend.layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="container mx-auto py-1">
    <h1 class="text-3xl font-bold text-indigo-700 mb-8">Welcome back, {{ $user->name }} 👋</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Profile Overview -->
        <div class="bg-white rounded-2xl shadow-md hover:shadow-lg transition p-6">
            <div class="flex items-center space-x-6">
                <!-- Profile Image -->
                <div class="flex-shrink-0">
                    @if($user->profile_image)
                        <img class="h-24 w-24 rounded-full object-cover border-4 border-indigo-200" src="{{ Storage::url($user->profile_image) }}" alt="Profile">
                    @else
                        <div class="h-24 w-24 rounded-full bg-indigo-600 flex items-center justify-center text-white text-3xl font-bold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <!-- Profile Info -->
                <div>
                    <h2 class="text-2xl font-semibold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-gray-500 text-sm">{{ $user->email }}</p>

                    <div class="mt-3">
                        <span class="inline-block px-3 py-1 text-xs font-medium rounded-full 
                            {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $user->is_active ? 'Active Student' : 'Inactive' }}
                        </span>
                    </div>

                    <div class="mt-4 flex gap-3">
                        <a href="{{ route('student.profile.edit') }}" 
                           class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 text-sm flex items-center gap-2">
                            <i class="fas fa-user-edit"></i> Edit Profile
                        </a>

                        <a href="{{ route('student.profile.change-password') }}"
                           class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 text-sm flex items-center gap-2">
                            <i class="fas fa-key"></i> Change Password
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl shadow-md hover:shadow-lg transition p-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions ⚡</h3>
            <div class="space-y-3">
                <a href="{{ route('student.my-courses') }}" 
                   class="flex items-center p-4 border rounded-lg hover:bg-indigo-50 transition">
                    <i class="fas fa-book-open text-indigo-600 text-xl mr-3"></i>
                    <div>
                        <p class="font-medium text-gray-900">My Courses</p>
                        <p class="text-sm text-gray-500">View and manage your purchased courses</p>
                    </div>
                </a>

                <a href="{{ route('student.my-exams') }}" 
                   class="flex items-center p-4 border rounded-lg hover:bg-indigo-50 transition">
                    <i class="fas fa-calendar-check text-indigo-600 text-xl mr-3"></i>
                    <div>
                        <p class="font-medium text-gray-900">My Exams</p>
                        <p class="text-sm text-gray-500">Check your registered exam dates</p>
                    </div>
                </a>

                <a href="{{ route('student.profile.edit') }}" 
                   class="flex items-center p-4 border rounded-lg hover:bg-indigo-50 transition">
                    <i class="fas fa-user-cog text-indigo-600 text-xl mr-3"></i>
                    <div>
                        <p class="font-medium text-gray-900">Profile Settings</p>
                        <p class="text-sm text-gray-500">Update your personal information</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
   
    <!-- Account Details -->
    <div class="mt-10 bg-white rounded-2xl shadow-md hover:shadow-lg transition p-6">
        <h3 class="text-2xl font-semibold text-indigo-700 mb-6 border-b pb-3">Account Overview 🧾</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-6 text-sm text-gray-700">
            <div>
                <p class="text-gray-500 font-medium">Full Name</p>
                <p class="mt-1 text-gray-900">{{ $user->name }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Email Address</p>
                <p class="mt-1 text-gray-900">{{ $user->email }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Phone Number</p>
                <p class="mt-1 text-gray-900">{{ $user->phone ?? 'Not provided' }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Member Since</p>
                <p class="mt-1 text-gray-900">{{ $user->created_at->format('M d, Y') }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Last Updated</p>
                <p class="mt-1 text-gray-900">{{ $user->updated_at->format('M d, Y') }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Account Status</p>
                <p class="mt-1">
                    <span class="px-2 py-1 text-xs rounded-full {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </p>
            </div>

            @if($user->address)
                <div class="md:col-span-2 lg:col-span-3">
                    <p class="text-gray-500 font-medium">Address</p>
                    <p class="mt-1 text-gray-900">{{ $user->address }}</p>
                </div>
            @endif
        </div>
    </div>
     <!-- Dashboard Summary Row -->

    <!-- ✅ Summary Widgets Row -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-10">
        <div class="bg-white rounded-xl shadow p-5 flex items-center space-x-4 hover:shadow-md transition">
            <div class="p-3 bg-indigo-100 text-indigo-600 rounded-full">
                <i class="fas fa-book text-2xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Purchased Courses</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $stats['purchased_courses'] ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-5 flex items-center space-x-4 hover:shadow-md transition">
            <div class="p-3 bg-green-100 text-green-600 rounded-full">
                <i class="fas fa-calendar-check text-2xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Upcoming Exams</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $stats['upcoming_exams'] ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-5 flex items-center space-x-4 hover:shadow-md transition">
            <div class="p-3 bg-yellow-100 text-yellow-600 rounded-full">
                <i class="fas fa-check-circle text-2xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Completed Exams</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $stats['completed_exams'] ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-5 flex items-center space-x-4 hover:shadow-md transition">
            <div class="p-3 bg-pink-100 text-pink-600 rounded-full">
                <i class="fas fa-wallet text-2xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Spent</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ format_price($stats['total_spent'] ?? 0) }}</h3>
            </div>
        </div>
    </div>

    <!-- ✅ Recent Activity Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <!-- 🧾 Recent Purchases -->
        <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Recent Purchases</h2>
                <a href="{{ route('student.my-purchases') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                    View All →
                </a>
            </div>

            @forelse ($recentPurchases as $purchase)
                <div class="border-b last:border-0 py-3">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium text-gray-800">{{ $purchase->course->title ?? 'Course' }}</p>
                            <p class="text-sm text-gray-500">Order: {{ $purchase->order_no }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-700 font-semibold">{{ format_price($purchase->amount) }}</p>
                            <span class="text-xs px-2 py-1 rounded-full 
                                {{ $purchase->status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($purchase->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-sm text-center py-6">No recent purchases found.</p>
            @endforelse
        </div>

        <!-- 🧮 Recent Exams -->
        <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Recent Exam Registrations</h2>
                <a href="{{ route('student.my-exams') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                    View All →
                </a>
            </div>

            @forelse ($recentExams as $exam)
                <div class="border-b last:border-0 py-3">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium text-gray-800">{{ $exam->examDate->course->title ?? 'Course' }}</p>
                            <p class="text-sm text-gray-500">
                                {{ $exam->examDate->date->format('M d, Y') }} • {{ $exam->examDate->start_time }} - {{ $exam->examDate->end_time }}
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs px-2 py-1 rounded-full 
                                {{ $exam->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($exam->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-sm text-center py-6">No exam registrations yet.</p>
            @endforelse
        </div>

    </div>
    
</div>
@endsection
