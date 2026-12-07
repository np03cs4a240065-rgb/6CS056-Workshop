
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<style>
    .course-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .course-header h1 {
        margin: 0;
        font-size: 28px;
        color: #222;
    }

    .create-btn {
        background: #2563eb;
        color: white;
        padding: 11px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
    }

    .create-btn:hover {
        background: #1d4ed8;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .course-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        min-width: 700px;
    }

    .course-table th {
        background: #f1f5f9;
        color: #334155;
        padding: 14px;
        text-align: left;
        font-size: 14px;
    }

    .course-table td {
        padding: 14px;
        border-bottom: 1px solid #e5e7eb;
        color: #444;
    }

    .course-table tr:hover {
        background: #f8fafc;
    }

    .status {
        background: #dcfce7;
        color: #166534;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .action-btn {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 13px;
        margin-right: 4px;
        border: none;
        cursor: pointer;
    }

    .view-btn {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .edit-btn {
        background: #fef3c7;
        color: #92400e;
    }

    .delete-btn {
        background: #fee2e2;
        color: #b91c1c;
    }

    .empty-message {
        text-align: center;
        padding: 35px;
        color: #777;
    }
</style>

<div class="course-header">
    <div>
        <h1>Courses</h1>
        <p style="color: #777; margin: 7px 0 0;">
            Manage your courses in one place.
        </p>
    </div>

    <a href="{{ route('courses.create') }}" class="create-btn">
        + Create Course
    </a>
</div>

<div class="table-wrapper">
    <table class="course-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Course Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>

                    <td>
                        <strong>{{ $course->name }}</strong>
                    </td>

                    <td>{{ $course->duration }} weeks</td>

                    <td>{{ number_format($course->fee, 2) }}</td>

                    <td>{{ $course->difficulty }}</td>

                    <td>
                        @if($course->is_active)
                            <span class="status">Active</span>
                        @else
                            <span class="status inactive">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('courses.show', $course->id) }}"
                           class="action-btn view-btn">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course->id) }}"
                           class="action-btn edit-btn">
                            Edit
                        </a>

                        <form action="{{ route('courses.destroy', $course->id) }}"
                              method="POST"
                              style="display: inline;"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="action-btn delete-btn">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-message">
                        No courses available. Click Create Course to add one.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
