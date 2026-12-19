<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Training Institute')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-gray-50 text-gray-800">

    <!-- Navigation Bar -->
    <nav class="bg-gray-900 text-white px-4 py-4 sm:px-6">
        <div class="max-w-6xl mx-auto flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            <!-- Brand -->
            <a href="{{ url('/') }}"
               class="text-2xl font-bold text-white">
                Training Institute
            </a>

            <!-- Navigation Links -->
            <div class="flex flex-wrap items-center gap-4">

                @auth
                    <a href="{{ route('courses.index') }}"
                       class="hover:text-blue-300 transition">
                        Courses
                    </a>

                    <a href="{{ route('students.index') }}"
                       class="hover:text-blue-300 transition">
                        Students
                    </a>

                    <span class="text-gray-300">
                        Welcome, {{ auth()->user()->name }}
                    </span>

                    <!-- Logout -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md transition">
                            Logout
                        </button>
                    </form>

                @else
                    <a href="{{ route('register') }}"
                       class="hover:text-blue-300 transition">
                        Register
                    </a>

                    <a href="{{ route('login') }}"
                       class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-md transition">
                        Login
                    </a>
                @endauth

            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-6 sm:px-6 lg:px-8">

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 text-green-800 border border-green-300 rounded-lg p-4 mb-5">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Messages -->
        @if($errors->any())
            <div class="bg-red-100 text-red-800 border border-red-300 rounded-lg p-4 mb-5">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-5 text-center text-sm text-gray-600">
        <p>
            &copy; {{ date('Y') }} Training Institute. All rights reserved.
        </p>
    </footer>

</body>
</html>
