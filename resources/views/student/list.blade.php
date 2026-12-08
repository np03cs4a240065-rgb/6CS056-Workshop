
@extends('layouts.app')

@section('title', 'Students')

@section('content')

<div class="container" style="max-width: 1150px; margin: 70px auto;">

    <h2>Students</h2>

    <a href="{{ route('students.create') }}"
       style="display: inline-block; background: #2563eb; color: white;
              padding: 10px 16px; text-decoration: none;
              border-radius: 5px; margin-bottom: 20px;">
        Create Student
    </a>

    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46;
                    padding: 12px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <table style="width: 100%; border-collapse: collapse;">

        <thead>
            <tr style="background: #f3f4f6;">
                <th style="border: 1px solid #ddd; padding: 12px;">ID</th>
                <th style="border: 1px solid #ddd; padding: 12px;">Name</th>
                <th style="border: 1px solid #ddd; padding: 12px;">Email</th>
                <th style="border: 1px solid #ddd; padding: 12px;">Phone</th>
                <th style="border: 1px solid #ddd; padding: 12px;">Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($students as $student)

                <tr>
                    <td style="border: 1px solid #ddd; padding: 12px;">
                        {{ $loop->iteration }}
                    </td>

                    <td style="border: 1px solid #ddd; padding: 12px;">
                        {{ $student->name }}
                    </td>

                    <td style="border: 1px solid #ddd; padding: 12px;">
                        {{ $student->email }}
                    </td>

                    <td style="border: 1px solid #ddd; padding: 12px;">
                        {{ $student->phone }}
                    </td>

                    <td style="border: 1px solid #ddd; padding: 12px;">

                        <a href="{{ route('students.show', $student->id) }}">
                            View
                        </a>

                        <a href="{{ route('students.edit', $student->id) }}"
                           style="margin-left: 10px;">
                            Edit
                        </a>

                        <form action="{{ route('students.destroy', $student->id) }}"
                              method="POST"
                              style="display: inline-block; margin-left: 10px;"
                              onsubmit="return confirm('Are you sure you want to delete this student?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    style="background: #2563eb; color: white;
                                           padding: 9px 14px; border: none;
                                           border-radius: 5px; cursor: pointer;">
                                Delete
                            </button>

                        </form>

                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5"
                        style="text-align: center; padding: 20px;">
                        No students found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection
