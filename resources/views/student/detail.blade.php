
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Student Details</h1>
        <p class="text-gray-500 mt-1">View complete student information.</p>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-lg bg-green-100 px-4 py-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-xl p-6 sm:p-8">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <div>
                <label class="block text-sm font-medium text-gray-500 mb-1">Student ID</label>
                <p class="text-gray-800 font-semibold">{{ $student->id }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-500 mb-1">Full Name</label>
                <p class="text-gray-800 font-semibold">{{ $student->name }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-500 mb-1">Email Address</label>
                <p class="text-gray-800">{{ $student->email }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-500 mb-1">Phone Number</label>
                <p class="text-gray-800">{{ $student->phone }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-500 mb-1">Date of Birth</label>
                <p class="text-gray-800">{{ $student->date_of_birth ?: 'Not provided' }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-500 mb-1">Address</label>
                <p class="text-gray-800">{{ $student->address ?: 'Not provided' }}</p>
            </div>

        </div>

        <div class="border-t border-gray-200 mt-8 pt-6 flex flex-wrap gap-3">

            <a href="{{ route('students.edit', $student) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2.5 rounded-lg transition">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium px-5 py-2.5 rounded-lg transition">
                Back to Students
            </a>

        </div>

    </div>
</div>
@endsection
