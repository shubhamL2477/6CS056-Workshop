<x-layouts.app title="Log in">
    <section class="mx-auto w-full max-w-md rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Log in</h1>
        <p class="mt-2 text-sm text-slate-500">Sign in to manage training institute records.</p>
        <form action="{{ route('login') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            <x-form-input label="Email" name="email" type="email" />
            <x-form-input label="Password" name="password" type="password" />
            <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"> Remember me</label>
            <button type="submit" class="w-full rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">Log in</button>
        </form>
        <p class="mt-6 text-center text-sm text-slate-500">Don't have an account? <a class="font-semibold text-blue-600 hover:text-blue-700" href="{{ route('register') }}">Create one</a></p>
    </section>
</x-layouts.app>
