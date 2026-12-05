{{--
    Label + textarea + validation error, in one reusable component.
    Usage: <x-form.textarea label="Description" name="description" :value="$course->description" />
--}}
@props([
'label',
'name',
'value' => ''
])

<div class="form-group">

    <label for="{{ $name }}" class="form-label">
        {{ $label }}
    </label>

    <textarea
        name="{{ $name }}"
        id="{{ $name }}"
        {{ $attributes->class(['form-control']) }}>{{ old($name, $value) }}</textarea>

    @error($name)
    <div class="error">{{ $message }}</div>
    @enderror

</div>
