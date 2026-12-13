<x-layouts.app title="Register">
    <section class="mx-auto w-full max-w-md rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Create an account</h1>
        <p class="mt-2 text-sm text-slate-500">Register to manage your training institute records.</p>
        <form action="{{ route('register') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            <x-form-input label="Name" name="name" />
            <x-form-input label="Email" name="email" type="email" />
            <x-form-input label="Password" name="password" type="password" />
            <x-form-input label="Confirm password" name="password_confirmation" type="password" />
            <button type="submit" class="w-full rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">Register</button>
        </form>
        <p class="mt-6 text-center text-sm text-slate-500">Already registered? <a class="font-semibold text-blue-600 hover:text-blue-700" href="{{ route('login') }}">Log in</a></p>
    </section>
</x-layouts.app>
