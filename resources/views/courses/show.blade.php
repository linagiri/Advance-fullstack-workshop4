<x-layouts.app title="Course Details">

    <x-page-header
        title="Course Details"
        description="View information about this course">
        <a href="{{ route('courses.edit', $course) }}"
            class="btn btn-primary">
            Edit Course
        </a>
    </x-page-header>

    <div class="card">

        <h2>{{ $course->code }} - {{ $course->name }}</h2>

        <div class="detail-label">ID</div>

        <div class="detail-value">
            {{ $course->id }}
        </div>

        <div class="detail-label">Description</div>

        <div class="detail-value">
            {{ $course->description ?? 'No description provided.' }}
        </div>

        <div class="detail-label">Credits</div>

        <div class="detail-value">
            {{ $course->credits }}
        </div>

        <div class="detail-label">Owner</div>

        <div class="detail-value">
            {{ $course->user?->name ?? 'No owner' }}
        </div>

        <div class="detail-label">Created At</div>

        <div class="detail-value">
            {{ $course->created_at->format('M d, Y H:i') }}
        </div>

        <div class="actions">

            <a href="{{ route('courses.index') }}"
                class="btn btn-secondary">
                Back to Courses
            </a>

            <x-delete-form
                :action="route('courses.destroy', $course)"
                confirm="Delete this course?" />

        </div>

    </div>

</x-layouts.app>
