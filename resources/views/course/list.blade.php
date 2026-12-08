
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="container" style="max-width: 1150px; margin: 70px auto;">

    <h2>Courses</h2>

    <a href="{{ route('courses.create') }}"
       style="display: inline-block; background: #2563eb; color: white;
              padding: 10px 16px; text-decoration: none;
              border-radius: 5px; margin-bottom: 20px;">
        Create Course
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
                <th style="border: 1px solid #ddd; padding: 12px;">Duration</th>
                <th style="border: 1px solid #ddd; padding: 12px;">Fee</th>
                <th style="border: 1px solid #ddd; padding: 12px;">Difficulty</th>
                <th style="border: 1px solid #ddd; padding: 12px;">Active</th>
                <th style="border: 1px solid #ddd; padding: 12px;">Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($courses as $course)

                <tr>
                    <td style="border: 1px solid #ddd; padding: 12px;">
                        {{ $loop->iteration }}
                    </td>

                    <td style="border: 1px solid #ddd; padding: 12px;">
                        {{ $course->name }}
                    </td>

                    <td style="border: 1px solid #ddd; padding: 12px;">
                        {{ $course->duration }} weeks
                    </td>

                    <td style="border: 1px solid #ddd; padding: 12px;">
                        {{ number_format($course->fee, 2) }}
                    </td>

                    <td style="border: 1px solid #ddd; padding: 12px;">
                        {{ $course->difficulty }}
                    </td>

                    <td style="border: 1px solid #ddd; padding: 12px;">
                        {{ $course->is_active ? 'Yes' : 'No' }}
                    </td>

                    <td style="border: 1px solid #ddd; padding: 12px;">

                        <a href="{{ route('courses.show', $course->id) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course->id) }}"
                           style="margin-left: 10px;">
                            Edit
                        </a>

                        <form action="{{ route('courses.destroy', $course->id) }}"
                              method="POST"
                              style="display: inline-block; margin-left: 10px;"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">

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
                    <td colspan="7"
                        style="text-align: center; padding: 20px;">
                        No courses found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection
