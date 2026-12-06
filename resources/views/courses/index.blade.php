<x-layouts.app title="Courses">

    <x-page-header
        title="{{ auth()->user()->isAdmin() ? 'All Courses' : 'My Courses' }}"
        description="{{ auth()->user()->isAdmin() ? 'As admin you can see and manage every course' : 'Courses you have created' }}">
        <a href="{{ route('courses.create') }}"
            class="btn btn-primary">
            + Create Course
        </a>
    </x-page-header>

    <div class="card">

        {{-- Search input --}}
        <div class="form-group">
            <label for="course-search" class="form-label">Search Courses</label>
            <input
                type="search"
                id="course-search"
                class="form-control"
                placeholder="Search by course name..."
            >
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Credits</th>

                        {{-- Owner column: admins only --}}
                        @if(auth()->user()->isAdmin())
                        <th>Owner</th>
                        @endif

                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results">

                    @forelse($courses as $course)

                    <tr>
                        <td>{{ $course->id }}</td>

                        <td>
                            <strong>{{ $course->code }}</strong>
                        </td>

                        <td>{{ $course->name }}</td>

                        <td>{{ $course->credits }}</td>

                        @if(auth()->user()->isAdmin())
                        <td>{{ $course->user?->name ?? 'No owner' }}</td>
                        @endif

                        <td>
                            <div class="actions">

                                {{-- Only show buttons the manage-course gate allows --}}
                                @can('manage-course', $course)

                                <a href="{{ route('courses.show', $course) }}"
                                    class="btn btn-outline">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}"
                                    class="btn btn-secondary">
                                    Edit
                                </a>

                                <x-delete-form
                                    :action="route('courses.destroy', $course)"
                                    confirm="Delete this course?" />

                                @endcan

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}">
                            <div class="empty-state">
                                <h3>No courses found</h3>
                                <p>Create your first course to get started.</p>
                            </div>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@push('scripts')
<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    const isAdmin = @json(auth()->user()->isAdmin());
    const columnCount = isAdmin ? 6 : 5;
    const searchUrl = @json(route('courses.search'));

    let searchTimeout = null;
    let courseController = null;

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function messageRow(text) {
        return `<tr><td colspan="${columnCount}">${text}</td></tr>`;
    }

    async function searchCourses(search) {
        if (courseController) {
            courseController.abort();
        }
        courseController = new AbortController();

        const params = new URLSearchParams({ search: search.trim() });

        try {
            const response = await fetch(`${searchUrl}?${params}`, {
                signal: courseController.signal,
                headers: { 'Accept': 'application/json' },
            });

            if (!response.ok) {
                throw new Error(`Server responded with status ${response.status}`);
            }

            const courses = await response.json();

            courseResults.innerHTML = courses.length === 0
                ? messageRow('No courses found.')
                : courses.map(buildTableRow).join('');
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            console.error(error);
            courseResults.innerHTML = messageRow('Something went wrong while searching. Please try again.');
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => searchCourses(this.value), 300);
    });

    function buildTableRow(course) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        return `
            <tr>
                <td>${course.id}</td>
                <td><strong>${escapeHtml(course.code)}</strong></td>
                <td>${escapeHtml(course.name)}</td>
                <td>${escapeHtml(course.credits)}</td>
                ${isAdmin ? `<td>${escapeHtml(course.owner)}</td>` : ''}
                <td>
                    <div class="actions">
                        <a href="/courses/${course.id}" class="btn btn-outline">View</a>
                        <a href="/courses/${course.id}/edit" class="btn btn-secondary">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline-form"
                              onsubmit="return confirm('Delete this course?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        `;
    }
</script>
@endpush

</x-layouts.app>