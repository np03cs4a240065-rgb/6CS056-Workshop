
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<style>
    .container {
        max-width: 960px;
        margin: 30px auto;
        padding: 24px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #1f2937;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        max-width: 400px;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 15px;
        box-sizing: border-box;
    }

    .form-group textarea {
        width: 100%;
        max-width: 500px;
        height: 120px;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        resize: vertical;
        line-height: 1.5;
        font-family: Arial, sans-serif;
        font-size: 15px;
        box-sizing: border-box;
    }

    .checkbox-group {
        margin: 18px 0;
    }

    .checkbox-group label {
        font-weight: normal;
    }

    .btn {
        display: inline-block;
        background: #2563eb;
        color: white;
        padding: 9px 16px;
        border: none;
        border-radius: 4px;
        text-decoration: none;
        cursor: pointer;
        font-size: 15px;
    }

    .btn:hover {
        background: #1d4ed8;
    }

    .cancel-btn {
        margin-left: 10px;
        color: #2563eb;
        text-decoration: none;
    }

    .cancel-btn:hover {
        text-decoration: underline;
    }

    .error-message {
        color: red;
        margin-bottom: 15px;
    }

</style>

<div class="container">

    <h1>Edit Course</h1>

    @if ($errors->any())
        <div class="error-message">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('courses.update', $course->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Course Name:</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $course->name) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="description">Description:</label>
            <textarea
                id="description"
                name="description"
            >{{ old('description', $course->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="duration">Duration (Weeks):</label>
            <input
                type="number"
                id="duration"
                name="duration"
                value="{{ old('duration', $course->duration) }}"
                min="1"
                required
            >
        </div>

        <div class="form-group">
            <label for="fee">Fee:</label>
            <input
                type="number"
                id="fee"
                name="fee"
                value="{{ old('fee', $course->fee) }}"
                min="0"
                step="0.01"
                required
            >
        </div>

        <div class="form-group">
            <label for="difficulty">Difficulty:</label>
            <select id="difficulty" name="difficulty" required>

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

        <div class="checkbox-group">
            <input
                type="checkbox"
                id="is_active"
                name="is_active"
                value="1"
                {{ old('is_active', $course->is_active) ? 'checked' : '' }}
            >

            <label for="is_active">Active Course</label>
        </div>

        <button type="submit" class="btn">
            Update Course
        </button>

        <a href="{{ route('courses.index') }}" class="cancel-btn">
            Cancel
        </a>

    </form>

</div>

@endsection
