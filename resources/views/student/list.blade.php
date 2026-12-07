
@extends('layouts.app')

@section('title', 'Students')

@section('content')

<style>
    .student-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .student-header h1 {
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

    .student-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        min-width: 650px;
    }

    .student-table th {
        background: #f1f5f9;
        color: #334155;
        padding: 14px;
        text-align: left;
        font-size: 14px;
    }

    .student-table td {
        padding: 14px;
        border-bottom: 1px solid #e5e7eb;
        color: #444;
    }

    .student-table tr:hover {
        background: #f8fafc;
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

<div class="student-header">
    <div>
        <h1>Students</h1>
        <p style="color: #777; margin: 7px 0 0;">
            Manage all student records in one place.
        </p>
    </div>

    <a href="{{ route('students.create') }}" class="create-btn">
        + Create Student
    </a>
</div>

<div class="table-wrapper">
    <table class="student-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>

                    <td>
                        <strong>{{ $student->name }}</strong>
                    </td>

                    <td>{{ $student->email }}</td>

                    <td>{{ $student->phone }}</td>

                    <td>
                        <a href="{{ route('students.show', $student) }}"
                           class="action-btn view-btn">
                            View
                        </a>

                        <a href="{{ route('students.edit', $student) }}"
                           class="action-btn edit-btn">
                            Edit
                        </a>

                        <form
                            action="{{ route('students.destroy', $student) }}"
                            method="POST"
                            style="display: inline;"
                            onsubmit="return confirm('Are you sure you want to delete this student?')">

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
                    <td colspan="5" class="empty-message">
                        No students found. Click Create Student to add one.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
