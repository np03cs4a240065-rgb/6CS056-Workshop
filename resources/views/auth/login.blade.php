
@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">

    <h1 class="text-3xl font-bold text-gray-900 mb-2">
        User Login
    </h1>

    <p class="text-gray-500 mb-6">
        Welcome back! Login to your account.
    </p>

    <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
        @csrf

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

        <button
            type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition cursor-pointer">
            Login
        </button>

    </form>

    <p class="text-center text-gray-600 mt-6">
        Don't have an account?
        <a href="{{ route('register') }}"
           class="text-blue-600 hover:text-blue-800 font-semibold">
            Register here
        </a>
    </p>

</div>

@endsection
