
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<div class="max-w-3xl mx-auto">

    <!-- Page Heading -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Edit Course
        </h1>

        <p class="text-gray-500 mt-2">
            Update the course details below.
        </p>
    </div>

    <!-- Form Card -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-700 rounded-lg p-4 mb-6">
                <p class="font-semibold mb-2">
                    Please fix the following errors:
                </p>

                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('courses.update', $course->id) }}"
              method="POST"
              class="space-y-5">

            @csrf
            @method('PUT')

            <!-- Course Name -->
            <div>
                <label for="name"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Course Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $course->name) }}"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                >
            </div>

            <!-- Description -->
            <div>
                <label for="description"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                >{{ old('description', $course->description) }}</textarea>
            </div>

            <!-- Duration and Fee -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label for="duration"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        Duration (Weeks)
                    </label>

                    <input
                        type="number"
                        id="duration"
                        name="duration"
                        value="{{ old('duration', $course->duration) }}"
                        min="1"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="fee"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        Fee (Rs.)
                    </label>

                    <input
                        type="number"
                        id="fee"
                        name="fee"
                        value="{{ old('fee', $course->fee) }}"
                        min="0"
                        step="0.01"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    >
                </div>

            </div>

            <!-- Difficulty -->
            <div>
                <label for="difficulty"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Difficulty Level
                </label>

                <select
                    id="difficulty"
                    name="difficulty"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none"
                >

                    <option value="Easy"
                        {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>
                        Easy
                    </option>

                    <option value="Medium"
                        {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>
                        Medium
                    </option>

                    <option value="Hard"
                        {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>
                        Hard
                    </option>

                </select>
            </div>

            <!-- Active Course -->
            <div class="flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-lg p-4">

                <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    {{ old('is_active', $course->is_active) ? 'checked' : '' }}
                    class="w-5 h-5 accent-blue-600"
                >

                <label for="is_active"
                       class="text-sm font-medium text-gray-700">
                    Active Course
                </label>

            </div>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 pt-4">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition"
                >
                    Update Course
                </button>

                <a
                    href="{{ route('courses.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-6 py-3 rounded-lg text-center transition"
                >
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
