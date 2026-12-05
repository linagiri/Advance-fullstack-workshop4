<x-layouts.app title="Create Course">

    <x-page-header
        title="Create Course"
        description="Add a new course - it will belong to you" />

    <div class="card">

        <form action="{{ route('courses.store') }}" method="POST">

            @csrf

            @include('courses._form')

            <x-button type="submit">
                Save Course
            </x-button>

            <a href="{{ route('courses.index') }}"
                class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</x-layouts.app>
