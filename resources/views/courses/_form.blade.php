{{--
    Shared Course fields, used by BOTH create.blade.php and edit.blade.php.
    The create page gets an empty new Course, the edit page gets the real one.
--}}

<x-form.input
    label="Course Code"
    name="code"
    :value="$course->code" />

<x-form.input
    label="Course Name"
    name="name"
    :value="$course->name" />

<x-form.textarea
    label="Description"
    name="description"
    :value="$course->description" />

<x-form.input
    label="Credits"
    name="credits"
    type="number"
    min="1"
    max="60"
    :value="$course->credits" />
