
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">Courses</h1>
        <p class="text-gray-500 mt-2">
            Manage your courses in one place.
        </p>
    </div>

    <a href="{{ route('courses.create') }}"
       class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-3 rounded-lg shadow-sm transition text-center">
        + Create Course
    </a>

</div>

<!-- Course Search -->
<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 mb-6">

    <label for="course-search"
           class="block text-sm font-semibold text-gray-700 mb-2">
        Search Courses
    </label>

    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
        class="w-full sm:max-w-md px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
    >

</div>

<!-- Course Table -->
<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full min-w-[750px] text-left">

            <thead class="bg-gray-100 text-gray-600 text-sm uppercase">
                <tr>
                    <th class="px-5 py-4">ID</th>
                    <th class="px-5 py-4">Course Name</th>
                    <th class="px-5 py-4">Duration</th>
                    <th class="px-5 py-4">Fee</th>
                    <th class="px-5 py-4">Difficulty</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results" class="divide-y divide-gray-200">

                @forelse($courses as $course)

                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-5 py-4 text-gray-600">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-5 py-4 font-semibold text-gray-800">
                            {{ $course->name }}
                        </td>

                        <td class="px-5 py-4 text-gray-600">
                            {{ $course->duration }} weeks
                        </td>

                        <td class="px-5 py-4 text-gray-600">
                            Rs. {{ number_format($course->fee, 2) }}
                        </td>

                        <td class="px-5 py-4 text-gray-600">
                            {{ $course->difficulty }}
                        </td>

                        <td class="px-5 py-4">

                            @if($course->is_active)
                                <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    Active
                                </span>
                            @else
                                <span class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    Inactive
                                </span>
                            @endif

                        </td>

                        <td class="px-5 py-4">

                            <div class="flex items-center gap-2">

                                <a href="{{ route('courses.show', $course->id) }}"
                                   class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-2 rounded-md text-sm font-medium transition">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course->id) }}"
                                   class="bg-yellow-100 hover:bg-yellow-200 text-yellow-700 px-3 py-2 rounded-md text-sm font-medium transition">
                                    Edit
                                </a>

                                <form action="{{ route('courses.destroy', $course->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this course?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-2 rounded-md text-sm font-medium transition">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7"
                            class="text-center px-5 py-10 text-gray-500">
                            No courses available. Click Create Course to add one.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- Course Search Script -->
<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    const csrfToken = @json(csrf_token());
    const searchUrl = @json(route('courses.search'));

    let searchTimeout;
    let courseController = null;

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function(character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    function buildTableRow(course, index) {

        const id = Number(course.id);

        const status = course.is_active
            ? '<span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Active</span>'
            : '<span class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">Inactive</span>';

        return `
            <tr class="hover:bg-gray-50 transition">

                <td class="px-5 py-4 text-gray-600">
                    ${index + 1}
                </td>

                <td class="px-5 py-4 font-semibold text-gray-800">
                    ${escapeHTML(course.name)}
                </td>

                <td class="px-5 py-4 text-gray-600">
                    ${escapeHTML(course.duration)} weeks
                </td>

                <td class="px-5 py-4 text-gray-600">
                    Rs. ${Number(course.fee).toFixed(2)}
                </td>

                <td class="px-5 py-4 text-gray-600">
                    ${escapeHTML(course.difficulty)}
                </td>

                <td class="px-5 py-4">
                    ${status}
                </td>

                <td class="px-5 py-4">
                    <div class="flex items-center gap-2">

                        <a href="/courses/${id}"
                           class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-2 rounded-md text-sm font-medium">
                            View
                        </a>

                        <a href="/courses/${id}/edit"
                           class="bg-yellow-100 hover:bg-yellow-200 text-yellow-700 px-3 py-2 rounded-md text-sm font-medium">
                            Edit
                        </a>

                        <form action="/courses/${id}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">

                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit"
                                    class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-2 rounded-md text-sm font-medium">
                                Delete
                            </button>

                        </form>

                    </div>
                </td>

            </tr>
        `;
    }

    async function searchCourses(search) {

        if (courseController) {
            courseController.abort();
        }

        courseController = new AbortController();

        const params = new URLSearchParams({
            search: search
        });

        const url = `${searchUrl}?${params.toString()}`;

        try {

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                },
                signal: courseController.signal
            });

            if (!response.ok) {
                throw new Error('Unable to search courses.');
            }

            const courses = await response.json();

            if (!Array.isArray(courses)) {
                throw new Error('Invalid server response.');
            }

            if (courses.length === 0) {

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center px-5 py-10 text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                `;

                return;
            }

            courseResults.innerHTML = courses
                .map((course, index) => buildTableRow(course, index))
                .join('');

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error('Course search error:', error);

            courseResults.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center px-5 py-10 text-red-500">
                        Something went wrong. Please try again.
                    </td>
                </tr>
            `;
        }
    }

    searchInput.addEventListener('input', function() {

        clearTimeout(searchTimeout);

        const search = this.value;

        searchTimeout = setTimeout(function() {
            searchCourses(search);
        }, 300);

    });
</script>

@endsection
