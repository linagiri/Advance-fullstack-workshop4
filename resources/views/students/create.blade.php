<x-layouts.app title="Add Student">

    <x-page-header
        title="Add Student"
        description="Add a new student to the training institute" />

    <div class="card">

        <form action="{{ route('students.store') }}" method="POST">

            @csrf

            @include('students._form')

            <x-button type="submit">
                Save Student
            </x-button>

            <a href="{{ route('students.index') }}"
                class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</x-layouts.app>
