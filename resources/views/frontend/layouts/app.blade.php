<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Portal')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite([
    'resources/css/app.css',
    'resources/js/app.js',
    'resources/js/frontend.js',
    'resources/js/checkout.js',
    ])
</head>
<body class="bg-gray-50 font-sans antialiased">
    <!-- Navigation -->
    <nav class="bg-white shadow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Left section -->
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('student.dashboard') }}"><h1 class="text-xl font-bold text-indigo-600">Student Portal</h1></a>
                    </div>

                    <!-- Nav Links -->
                    <div class="hidden sm:ml-8 sm:flex sm:space-x-6">
                        <a href="{{ route('student.dashboard') }}" 
                           class="{{ request()->routeIs('student.dashboard') ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-600 hover:text-gray-900 hover:border-gray-300' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            <i class="fas fa-home mr-1"></i> Dashboard
                        </a>

                       

                        <a href="{{ route('student.my-courses') }}"
                            class="{{ request()->routeIs('student.my-courses') ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-600 hover:text-gray-900 hover:border-gray-300' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            <i class="fas fa-graduation-cap mr-1"></i> My Courses
                        </a>

                        <a href="{{ route('student.my-purchases') }}" 
                           class="{{ request()->routeIs('student.my-purchases.*') ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-600 hover:text-gray-900 hover:border-gray-300' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            <i class="fas fa-shopping-cart mr-1"></i> My Purchases
                        </a>                       

                        <a href="{{ route('student.my-exams') }}" 
                           class="{{ request()->routeIs('student.exams.*') ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-600 hover:text-gray-900 hover:border-gray-300' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            <i class="fas fa-calendar-check mr-1"></i> My Exams
                        </a>                        
                    </div>
                </div>

                <!-- Right section -->
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700 font-medium">{{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('student.logout') }}">
                        @csrf
                        <button type="submit" 
                                class="text-gray-700 hover:text-red-600 transition">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</body>
</html>
