<x-layouts.app title="Log in">
    <section class="auth-panel">
        <h1>Log in</h1>
        <p>Sign in to manage training institute records.</p>
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <x-form-input label="Email" name="email" type="email" />
            <x-form-input label="Password" name="password" type="password" />
            <label class="checkbox-label"><input type="checkbox" name="remember"> Remember me</label>
            <button type="submit" class="btn">Log in</button>
        </form>
        <p>Don't have an account? <a href="{{ route('register') }}">Create one</a></p>
    </section>
</x-layouts.app>
