<x-layouts.app title="Student Details">

    <x-page-header
        title="Student Details"
        description="View information about this student">
        <a href="{{ route('students.edit', $student) }}"
            class="btn btn-primary">
            Edit Student
        </a>
    </x-page-header>

    <div class="card">

        <h2>{{ $student->name }}</h2>

        <div class="detail-label">ID</div>

        <div class="detail-value">
            {{ $student->id }}
        </div>

        <div class="detail-label">Email</div>

        <div class="detail-value">
            {{ $student->email }}
        </div>

        <div class="detail-label">Phone</div>

        <div class="detail-value">
            {{ $student->phone }}
        </div>

        <div class="detail-label">Address</div>

        <div class="detail-value">
            {{ $student->address ?? 'No address provided.' }}
        </div>

        <div class="detail-label">Date of Birth</div>

        <div class="detail-value">
            {{ $student->date_of_birth?->format('d M Y') ?? 'Not set' }}
        </div>

        <div class="detail-label">Age</div>

        <div class="detail-value">
            {{ $student->age ?? 'Not available' }}
        </div>

        <div class="actions">

            <a href="{{ route('students.index') }}"
                class="btn btn-secondary">
                Back to Students
            </a>

            <x-delete-form
                :action="route('students.destroy', $student)"
                confirm="Delete this student?" />

        </div>

    </div>

</x-layouts.app>
