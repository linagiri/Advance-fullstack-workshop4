{{--
    Reusable delete button.
    Usage: <x-delete-form :action="route('students.destroy', $student)" />
--}}
@props([
'action',
'label' => 'Delete',
'confirm' => 'Are you sure you want to delete this record?'
])

<form action="{{ $action }}"
    method="POST"
    class="inline-form"
    onsubmit="return confirm('{{ $confirm }}')">

    @csrf
    @method('DELETE')

    <button type="submit" {{ $attributes->merge(['class' => 'btn btn-danger']) }}>
        {{ $label }}
    </button>

</form>
