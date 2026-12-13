<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Training Institute</a>
    <div class="nav-links">
        @auth
        <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
            Students
        </a>
        <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
            Courses
        </a>
        <span class="nav-user">{{ auth()->user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST" class="inline-form">
            @csrf
            <button type="submit" class="nav-button">Log out</button>
        </form>
        @endauth
        @guest
            <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Log in</a>
            <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">Register</a>
        @endguest
    </div>
</nav>
