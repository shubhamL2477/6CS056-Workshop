<x-layouts.app title="Register">
    <section class="auth-panel">
        <h1>Create an account</h1>
        <p>Register to manage your training institute records.</p>
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <x-form-input label="Name" name="name" />
            <x-form-input label="Email" name="email" type="email" />
            <x-form-input label="Password" name="password" type="password" />
            <x-form-input label="Confirm password" name="password_confirmation" type="password" />
            <button type="submit" class="btn">Register</button>
        </form>
        <p>Already registered? <a href="{{ route('login') }}">Log in</a></p>
    </section>
</x-layouts.app>
