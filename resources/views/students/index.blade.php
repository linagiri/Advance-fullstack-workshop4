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

                <tbody>

                    @forelse($students as $student)

                    <tr>
                        <td>{{ $student->id }}</td>

                        <td>
                            <strong>{{ $student->name }}</strong>
                        </td>

                        <td>{{ $student->email }}</td>

                        <td>{{ $student->phone }}</td>

                        <td>{{ $student->age ?? 'Not set' }}</td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('students.show', $student) }}"
                                    class="btn btn-outline">
                                    View
                                </a>

                                <a href="{{ route('students.edit', $student) }}"
                                    class="btn btn-secondary">
                                    Edit
                                </a>

                                <x-delete-form
                                    :action="route('students.destroy', $student)"
                                    confirm="Delete this student?" />

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <h3>No students found</h3>
                                <p>Add your first student to get started.</p>
                            </div>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-layouts.app>
