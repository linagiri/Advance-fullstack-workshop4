<x-layouts.app title="Students">

    <x-page-header
        title="All Students"
        description="Students are shared by all staff of the training institute">
        <a href="{{ route('students.create') }}"
            class="btn btn-primary">
            + Add Student
        </a>
    </x-page-header>

    <div class="card">

        {{-- NEW: search input --}}
        <div class="form-group">
            <label for="student-search">Search Students</label>
            <input type="search" id="student-search" placeholder="Search students...">
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Age</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                {{-- NEW: empty body, JavaScript fills the rows --}}
                <tbody id="student-table-body">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>

            </table>

        </div>

        {{-- NEW: pagination controls --}}
        <div id="student-pagination" class="actions" style="margin-top: 1rem;">
            <button type="button" id="student-previous" class="btn btn-outline" disabled>Previous</button>
            <span id="student-page">Page 1</span>
            <button type="button" id="student-next" class="btn btn-outline">Next</button>
        </div>

    </div>

    @push('scripts')
    <script>
        const dataUrl = @json(route('students.data'));
        const tableBody = document.querySelector('#student-table-body');
        const studentSearch = document.querySelector('#student-search');
        const COLUMNS = 6;

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        // Stops user text such as "<b>" being treated as HTML
        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function messageRow(text) {
            return `<tr><td colspan="${COLUMNS}">${text}</td></tr>`;
        }

        async function loadStudents(page = 1) {
            const search = studentSearch.value.trim();

            // Abort the previous request, then create a fresh controller
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            const params = new URLSearchParams({ page });
            if (search !== '') {
                params.set('search', search);
            }

            try {
                const response = await fetch(`${dataUrl}?${params}`, {
                    signal: studentController.signal,
                    headers: { 'Accept': 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                const data = await response.json();

                tableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.error(error);
                tableBody.innerHTML = messageRow('Something went wrong while loading students. Please try again.');
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return messageRow('No students found.');
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td><strong>${escapeHtml(student.name)}</strong></td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>${student.age ?? 'Not set'}</td>
                        <td>
                            <div class="actions">
                                <a href="/students/${student.id}" class="btn btn-outline">View</a>
                                <a href="/students/${student.id}/edit" class="btn btn-secondary">Edit</a>
                                <form action="/students/${student.id}" method="POST" class="inline-form"
                                      onsubmit="return confirm('Delete this student?')">
                                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page
            previousButton.disabled = currentStudentPage === 1;
            // Disable Next on the last page
            nextButton.disabled = currentStudentPage === lastStudentPage;
            // Show the current page
            pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        // Load the first page when the page opens
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // Next button
        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // Previous button
        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounced search: always starts from page 1
        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
    @endpush

</x-layouts.app>