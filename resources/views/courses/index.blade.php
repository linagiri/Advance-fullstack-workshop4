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

                <tbody>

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

</x-layouts.app>
