<x-layouts.app title="Login">
    <h1>Login</h1>

    @include('partials.errors')

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>
</x-layouts.app>
