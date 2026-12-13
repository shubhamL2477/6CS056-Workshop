<nav class="bg-slate-900 text-white shadow-sm">
    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
    <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight">Training Institute</a>
    <div class="flex flex-col items-start gap-2 text-sm sm:flex-row sm:items-center sm:gap-4">
        @auth
        <a href="{{ route('students.index') }}" class="rounded px-3 py-2 transition hover:bg-slate-700 {{ request()->routeIs('students.*') ? 'bg-slate-700' : '' }}">
            Students
        </a>
        <a href="{{ route('courses.index') }}" class="rounded px-3 py-2 transition hover:bg-slate-700 {{ request()->routeIs('courses.*') ? 'bg-slate-700' : '' }}">
            Courses
        </a>
        <span class="px-3 py-2 text-slate-300">{{ auth()->user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="rounded px-3 py-2 text-slate-200 transition hover:bg-slate-700">Log out</button>
        </form>
        @endauth
        @guest
            <a href="{{ route('login') }}" class="rounded px-3 py-2 transition hover:bg-slate-700 {{ request()->routeIs('login') ? 'bg-slate-700' : '' }}">Log in</a>
            <a href="{{ route('register') }}" class="rounded px-3 py-2 transition hover:bg-slate-700 {{ request()->routeIs('register') ? 'bg-slate-700' : '' }}">Register</a>
        @endguest
    </div>
    </div>
</nav>
