<x-layouts.app title="Edit Student">

    <x-page-header
        title="Edit Student"
        description="Update the details of this student" />

    <div class="card">

        <form action="{{ route('students.update', $student) }}" method="POST">

            @csrf
            @method('PUT')

            @include('students._form')

            <x-button type="submit">
                Update Student
            </x-button>

            <a href="{{ route('students.show', $student) }}"
                class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</x-layouts.app>
