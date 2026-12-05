{{--
    Flash message component.
    Reads the message from the session itself, so it is placed ONCE in the
    layout instead of being repeated on every page.

    Usage: <x-alert />               shows session('success') in green
           <x-alert type="error" />  shows session('error') in red
--}}
@props(['type' => 'success'])

@if(session($type))
<div class="alert alert-{{ $type }}">
    {{ session($type) }}
</div>
@endif
