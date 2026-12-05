<x-layouts.app title="Edit Course">

    <x-page-header
        title="Edit Course"
        description="Update the details of this course" />

    <div class="card">

        <form action="{{ route('courses.update', $course) }}" method="POST">

            @csrf
            @method('PUT')

            @include('courses._form')

            <x-button type="submit">
                Update Course
            </x-button>

            <a href="{{ route('courses.show', $course) }}"
                class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</x-layouts.app>
