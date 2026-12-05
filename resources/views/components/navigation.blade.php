<aside class="sidebar">
    <div class="logo">
        Training Institute
    </div>
    <nav>
        {{-- Logged-in users --}}
        @auth
        <a href="{{ route('courses.index') }}"
            class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
            Courses
        </a>

        <a href="{{ route('students.index') }}"
            class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
            Students
        </a>

        <div class="nav-user">
            <div class="nav-user-name">{{ auth()->user()->name }}</div>
            <span class="badge badge-role-{{ auth()->user()->role }}">
                {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>

        {{-- Logout must be a POST form (with @csrf), not a link --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <x-button type="submit" variant="outline">
                Log out
            </x-button>
        </form>
        @endauth

        {{-- Visitors who are not logged in --}}
        @guest
        <a href="{{ route('register') }}"
            class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}">
            Register
        </a>

        <a href="{{ route('login') }}"
            class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">
            Login
        </a>
        @endguest
    </nav>

</aside>
