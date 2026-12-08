
@extends('layouts.app')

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

    /* Students table */
    .students-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 5px;
        font-size: 14px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
    }

    .students-table thead {
        background: #f1f3f7;
    }

    .students-table th {
        background: #f1f3f7;
        color: #333;
        text-align: left;
        padding: 14px 10px;
        border-bottom: 2px solid #d1d5db;
    }

    .students-table td {
        padding: 14px 10px;
        border-bottom: 1px solid #d1d5db;
        background: #ffffff;
    }

    .students-table tbody tr:nth-child(even) td {
        background: #f9fafb;
    }

    .students-table tbody tr:hover td {
        background: #f0f4ff;
    }

    /* Action buttons */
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

    .pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .pagination button {
        padding: 9px 16px;
        border: none;
        border-radius: 5px;
        background: #2864dc;
        color: white;
        cursor: pointer;
    }

    .pagination button:disabled {
        background: #ccc;
        cursor: not-allowed;
    }

    .pagination-info {
        color: #555;
        font-size: 14px;
    }

    .error-message {
        color: #b91c1c;
        background: #fee2e2;
        padding: 12px;
        border-radius: 5px;
        margin-bottom: 15px;
        display: none;
    }

    .empty-message {
        text-align: center;
        padding: 20px;
        color: #777;
    }

    @media (max-width: 700px) {
        .students-card {
            padding: 15px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .students-table {
            min-width: 650px;
        }
    }
</style>

<div class="students-page">

    <div class="students-card">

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
            id="searchInput"
            class="search-box"
            placeholder="Search students by name..."
        >

        <div id="errorMessage" class="error-message"></div>

        <div class="table-wrapper">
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

                <tbody id="studentsTableBody">
                    <tr>
                        <td colspan="5" class="empty-message">
                            Loading students...
                        </td>
                    </tr>
                </tbody>

            </table>
        </div>

        <div class="pagination">

            <button type="button" id="previousBtn" disabled>
                Previous
            </button>

            <span id="paginationInfo" class="pagination-info">
                Page 1 of 1
            </span>

            <button type="button" id="nextBtn" disabled>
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
                <td colspan="5" class="empty-message">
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
                    <td colspan="5" class="empty-message">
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
                    <td colspan="5" class="empty-message">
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

            row.innerHTML = `
                <td>${serialNumber}</td>

                <td>${escapeHTML(student.name)}</td>

                <td>${escapeHTML(student.email)}</td>

                <td>${escapeHTML(student.phone)}</td>

                <td>
                    <a href="${studentBaseUrl}/${student.id}"
                       class="action-btn view-btn">
                        View
                    </a>

                    <a href="${studentBaseUrl}/${student.id}/edit"
                       class="action-btn edit-btn">
                        Edit
                    </a>

                    <form action="${studentBaseUrl}/${student.id}"
                          method="POST"
                          style="display:inline;"
                          onsubmit="return confirm('Are you sure you want to delete this student?');">

                        <input type="hidden" name="_token"
                               value="${csrfToken}">

                        <input type="hidden" name="_method"
                               value="DELETE">

                        <button type="submit"
                                class="action-btn delete-btn">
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
