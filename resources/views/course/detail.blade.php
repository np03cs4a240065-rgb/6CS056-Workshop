
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="max-w-3xl mx-auto">

    <!-- Page Heading -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Course Details
        </h1>

        <p class="text-gray-500 mt-2">
            View complete information about this course.
        </p>
    </div>

    <!-- Details Card -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">

        <div class="space-y-6">

            <!-- Course Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-500 mb-2">
                    Course Name
                </label>

                <p class="text-lg font-semibold text-gray-800">
                    {{ $course->name }}
                </p>
            </div>

            <div class="border-t border-gray-100"></div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-semibold text-gray-500 mb-2">
                    Description
                </label>

                <p class="text-gray-800 leading-relaxed">
                    {{ $course->description ?: 'No description available.' }}
                </p>
            </div>

            <div class="border-t border-gray-100"></div>

            <!-- Duration and Fee -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-2">
                        Duration
                    </label>

                    <p class="text-gray-800 font-medium">
                        {{ $course->duration }} weeks
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-2">
                        Course Fee
                    </label>

                    <p class="text-gray-800 font-medium">
                        Rs. {{ number_format($course->fee, 2) }}
                    </p>
                </div>

            </div>

            <div class="border-t border-gray-100"></div>

            <!-- Difficulty and Status -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-2">
                        Difficulty Level
                    </label>

                    <p class="text-gray-800 font-medium">
                        {{ $course->difficulty }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-2">
                        Course Status
                    </label>

                    @if($course->is_active)
                        <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                            Active
                        </span>
                    @else
                        <span class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">
                            Inactive
                        </span>
                    @endif
                </div>

            </div>

        </div>

        <!-- Buttons -->
        <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">

            <a
                href="{{ route('courses.edit', $course->id) }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg text-center transition"
            >
                Edit Course
            </a>

            <a
                href="{{ route('courses.index') }}"
                class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-6 py-3 rounded-lg text-center transition"
            >
                Back to Courses
            </a>

        </div>

    </div>

</div>

@endsection
