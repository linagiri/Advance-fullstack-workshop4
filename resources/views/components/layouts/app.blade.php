{{--
    The one page shell every page uses:
    <x-layouts.app title="Courses"> ...page content... </x-layouts.app>
--}}
@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- NEW: lets JavaScript read the CSRF token for forms it builds itself --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} | Training Institute</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    <div class="app-layout">

        {{-- Navigation bar (one file, shown on every page) --}}
        <x-navigation />

        <div class="main-content">

            <header class="topbar">
                Training Institute Management System
            </header>

            <main class="content">

                {{-- Flash messages, written once here instead of on every page --}}
                <x-alert />
                <x-alert type="error" />

                {{ $slot }}

            </main>

            {{-- Footer (one file, shown on every page) --}}
            <x-footer />

        </div>

    </div>

    {{-- NEW: pages add their own <script> here with @push('scripts') --}}
    @stack('scripts')

</body>

</html>