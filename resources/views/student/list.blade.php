
@extends('layouts.app')

@section('title', 'Students')

@section('content')

<style>
    .students-page {
        background: #f5f5f5;
        min-height: calc(100vh - 70px);
        padding: 35px 20px;
    }

    .students-card {
        max-width: 1100px;
        margin: 0 auto;
        background: white;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .students-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .students-header h2 {
        margin: 0 0 5px;
        font-size: 24px;
    }

    .students-header p {
        color: #777;
        margin: 0;
        font-size: 14px;
    }

    .create-btn {
        background: #2864dc;
        color: white;
        padding: 11px 18px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
    }

    .create-btn:hover {
        background: #174db5;
        color: white;
    }

    .search-box {
        width: 320px;
        max-width: 100%;
        padding: 11px;
        border: 1px solid #ccc;
        border-radius: 5px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .students-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 5px;
        font-size: 14px;
    }

    .students-table th {
        background: #f1f3f7;
        color: #333;
        text-align: left;
        padding: 13px 10px;
    }

    .students-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #eee;
    }

    .students-table tr:hover {
        background: #fafafa;
    }

    /* Action buttons matching Courses page */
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

    .success-message {
        background: #d4edda;
        color: #155724;
        padding: 12px;
        border-radius: 4px;
        margin-bottom: 18px;
    }

    .error-message {
        color: red;
        margin-bottom: 12px;
    }

    .pagination {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-top: 25px;
    }

    .pagination button {
        background: #2864dc;
        color: white;
        border: none;
        padding: 9px 16px;
        border-radius: 5px;
        cursor: pointer;
    }

    .pagination button:disabled {
        background: #ddd;
        color: #999;
        cursor: not-allowed;
    }

    #page-info {
        font-size: 14px;
        color: #333;
    }

    @media (max-width: 700px) {
        .students-card {
            padding: 15px;
            overflow-x: auto;
        }

        .students-table {
            min-width: 650px;
        }
    }
</style>

<div class="students-page">

    <div class="students-card">

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="students-header">
            <div>
                <h2>Students</h2>
                <p>Manage your students in one place.</p>
            </div>

            <a href="{{ route('students.create') }}" class="create-btn">
                + Create Student
            </a>
        </div>

        <input
            type="text"
            id="student-search"
            class="search-box"
            placeholder="Search students by name..."
        >

        <div id="error-message" class="error-message"></div>

        <table class="students-table">
            <thead>
                <tr>
                    <th>S.N.</th>
                    <th>Student Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="student-results">
                <tr>
                    <td colspan="5">Loading students...</td>
                </tr>
            </tbody>
        </table>

        <div class="pagination">
            <button type="button" id="previous-button" disabled>
                Previous
            </button>

            <span id="page-info">Page 1 of 1</span>

            <button type="button" id="next-button" disabled>
                Next
            </button>
        </div>

    </div>
</div>

<script>
    const dataUrl = @json(route('students.data'));

    const searchInput = document.getElementById('student-search');
    const resultsBody = document.getElementById('student-results');
    const previousButton = document.getElementById('previous-button');
    const nextButton = document.getElementById('next-button');
    const pageInfo = document.getElementById('page-info');
    const errorMessage = document.getElementById('error-message');

    const perPage = 10;

    let currentPage = 1;
    let lastPage = 1;
    let searchTimeout = null;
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

    function displayStudents(students) {
        resultsBody.innerHTML = '';

        if (students.length === 0) {
            resultsBody.innerHTML = `
                <tr>
                    <td colspan="5" style="text-align:center; padding:30px;">
                        No students available.
                    </td>
                </tr>
            `;
            return;
        }

        students.forEach(function(student, index) {

            const serialNumber = ((currentPage - 1) * perPage) + index + 1;

            const id = encodeURIComponent(student.id);

            const row = document.createElement('tr');

            row.innerHTML = `
                <td>${serialNumber}</td>

                <td>${escapeHTML(student.name)}</td>

                <td>${escapeHTML(student.email)}</td>

                <td>${escapeHTML(student.phone)}</td>

                <td>
                    <a href="/students/${id}"
                       class="action-btn view-btn">
                        View
                    </a>

                    <a href="/students/${id}/edit"
                       class="action-btn edit-btn">
                        Edit
                    </a>

                    <form action="/students/${id}"
                          method="POST"
                          style="display:inline;"
                          onsubmit="return confirm('Are you sure you want to delete this student?')">

                        <input type="hidden"
                               name="_token"
                               value="{{ csrf_token() }}">

                        <input type="hidden"
                               name="_method"
                               value="DELETE">

                        <button type="submit" class="action-btn delete-btn">
                            Delete
                        </button>
                    </form>
                </td>
            `;

            resultsBody.appendChild(row);
        });
    }

    async function loadStudents(page = 1) {

        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        errorMessage.textContent = '';

        try {
            const url = new URL(dataUrl, window.location.origin);

            url.searchParams.set('search', searchInput.value);
            url.searchParams.set('page', page);

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error('Failed to load students.');
            }

            const data = await response.json();

            currentPage = Number(data.current_page);
            lastPage = Number(data.last_page);

            displayStudents(data.students);

            pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;

            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            errorMessage.textContent =
                'Unable to load students. Please try again.';

            console.error(error);
        }
    }

    // Search with debounce
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(function() {
            loadStudents(1);
        }, 300);
    });

    // Previous button
    previousButton.addEventListener('click', function() {
        if (currentPage > 1) {
            loadStudents(currentPage - 1);
        }
    });

    // Next button
    nextButton.addEventListener('click', function() {
        if (currentPage < lastPage) {
            loadStudents(currentPage + 1);
        }
    });

    // Initial load
    loadStudents(1);

</script>

@endsection
