
@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">

    <h1 class="text-3xl font-bold text-gray-900 mb-2">
        Create Account
    </h1>

    <p class="text-gray-500 mb-6">
        Register to access the Training Institute system.
    </p>

    <form action="{{ route('register.submit') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Name
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                placeholder="Enter your name"
            >
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Email
            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                placeholder="Enter your email"
            >
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Password
            </label>

            <input
                type="password"
                name="password"
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                placeholder="Enter your password"
            >
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Confirm Password
            </label>

            <input
                type="password"
                name="password_confirmation"
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                placeholder="Confirm your password"
            >
        </div>

        <button
            type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition cursor-pointer">
            Register
        </button>

    </form>

    <p class="text-center text-gray-600 mt-6">
        Already have an account?
        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
            Login here
        </a>
    </p>

</div>

@endsection
