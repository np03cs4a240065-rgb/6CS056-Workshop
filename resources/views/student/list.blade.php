
@extends('layouts.app')

@section('title', 'Students')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- Page Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Students
            </h1>

            <p class="text-gray-500 mt-2">
                Manage your students in one place.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-3 rounded-lg text-center transition">
            + Create Student
        </a>

    </div>

    <!-- Students Card -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 sm:p-6">

        <!-- Search -->
        <div class="mb-6">
            <label for="searchInput"
                   class="block text-sm font-semibold text-gray-700 mb-2">
                Search Students
            </label>

            <input
                type="text"
                id="searchInput"
                placeholder="Search students by name..."
                class="w-full sm:max-w-md px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
            >
        </div>

        <!-- Error Message -->
        <div id="errorMessage"
             class="hidden bg-red-100 border border-red-300 text-red-700 rounded-lg p-4 mb-5">
        </div>

        <!-- Students Table -->
        <div class="overflow-x-auto">

            <table class="w-full min-w-[650px] text-sm text-left">

                <thead class="bg-gray-100 text-gray-700 uppercase">
                    <tr>
                        <th class="px-5 py-4 font-semibold">S.N.</th>
                        <th class="px-5 py-4 font-semibold">Student Name</th>
                        <th class="px-5 py-4 font-semibold">Email</th>
                        <th class="px-5 py-4 font-semibold">Phone</th>
                        <th class="px-5 py-4 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="studentsTableBody" class="divide-y divide-gray-200">

                    <tr>
                        <td colspan="5" class="text-center py-8 text-gray-500">
                            Loading students...
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mt-6 pt-5 border-t border-gray-200">

            <button
                type="button"
                id="previousBtn"
                disabled
                class="bg-blue-600 hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white px-5 py-2 rounded-lg font-medium transition">
                Previous
            </button>

            <span id="paginationInfo"
                  class="text-sm text-gray-600 font-medium">
                Page 1 of 1
            </span>

            <button
                type="button"
                id="nextBtn"
                disabled
                class="bg-blue-600 hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white px-5 py-2 rounded-lg font-medium transition">
                Next
            </button>

        </div>

    </div>

</div>

<script>

    const dataUrl = "{{ route('students.data') }}";
    const studentBaseUrl = "{{ url('/students') }}";
    const csrfToken = "{{ csrf_token() }}";

    const searchInput = document.getElementById('searchInput');
    const tableBody = document.getElementById('studentsTableBody');
    const previousBtn = document.getElementById('previousBtn');
    const nextBtn = document.getElementById('nextBtn');
    const paginationInfo = document.getElementById('paginationInfo');
    const errorMessage = document.getElementById('errorMessage');

    let currentPage = 1;
    let lastPage = 1;
    let perPage = 10;
    let debounceTimer;
    let controller = null;

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function(char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    async function loadStudents(page = 1) {

        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        errorMessage.style.display = 'none';

        tableBody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center py-8 text-gray-500">
                    Loading students...
                </td>
            </tr>
        `;

        const search = searchInput.value;

        try {

            const response = await fetch(
                `${dataUrl}?search=${encodeURIComponent(search)}&page=${page}`,
                {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: controller.signal
                }
            );

            if (!response.ok) {
                throw new Error('Unable to load students.');
            }

            const data = await response.json();

            currentPage = data.current_page;
            lastPage = data.last_page;

            displayStudents(data.students);

            updatePagination();

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center py-8 text-gray-500">
                        Failed to load students.
                    </td>
                </tr>
            `;

            errorMessage.textContent = error.message;
            errorMessage.style.display = 'block';
        }
    }

    function displayStudents(students) {

        if (!students || students.length === 0) {

            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center py-8 text-gray-500">
                        No students found.
                    </td>
                </tr>
            `;

            return;
        }

        tableBody.innerHTML = '';

        students.forEach((student, index) => {

            const serialNumber =
                ((currentPage - 1) * perPage) + index + 1;

            const row = document.createElement('tr');

            row.className = 'hover:bg-blue-50 transition';

            row.innerHTML = `
                <td class="px-5 py-4 text-gray-600">
                    ${serialNumber}
                </td>

                <td class="px-5 py-4 font-semibold text-gray-800">
                    ${escapeHTML(student.name)}
                </td>

                <td class="px-5 py-4 text-gray-600">
                    ${escapeHTML(student.email)}
                </td>

                <td class="px-5 py-4 text-gray-600">
                    ${escapeHTML(student.phone)}
                </td>

                <td class="px-5 py-4 whitespace-nowrap">

                    <a href="${studentBaseUrl}/${student.id}"
                       class="inline-block bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-2 rounded-md font-medium mr-1 transition">
                        View
                    </a>

                    <a href="${studentBaseUrl}/${student.id}/edit"
                       class="inline-block bg-yellow-100 hover:bg-yellow-200 text-yellow-800 px-3 py-2 rounded-md font-medium mr-1 transition">
                        Edit
                    </a>

                    <form action="${studentBaseUrl}/${student.id}"
                          method="POST"
                          class="inline-block"
                          onsubmit="return confirm('Are you sure you want to delete this student?');">

                        <input type="hidden" name="_token"
                               value="${csrfToken}">

                        <input type="hidden" name="_method"
                               value="DELETE">

                        <button type="submit"
                                class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-2 rounded-md font-medium transition">
                            Delete
                        </button>

                    </form>

                </td>
            `;

            tableBody.appendChild(row);
        });
    }

    function updatePagination() {

        paginationInfo.textContent =
            `Page ${currentPage} of ${lastPage}`;

        previousBtn.disabled = currentPage <= 1;
        nextBtn.disabled = currentPage >= lastPage;
    }

    searchInput.addEventListener('input', function() {

        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(() => {
            currentPage = 1;
            loadStudents(1);
        }, 300);

    });

    previousBtn.addEventListener('click', function() {

        if (currentPage > 1) {
            loadStudents(currentPage - 1);
        }

    });

    nextBtn.addEventListener('click', function() {

        if (currentPage < lastPage) {
            loadStudents(currentPage + 1);
        }

    });

    loadStudents(1);

</script>

@endsection
