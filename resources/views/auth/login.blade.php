<x-layouts.app title="Login">
    <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        @include('partials.errors')

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-4">
                <label for="email" class="mb-2 block text-sm font-medium text-gray-700">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>
            <div class="mb-4">
                <label for="password" class="mb-2 block text-sm font-medium text-gray-700">Password</label>
                <input id="password" type="password" name="password" required
                       class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>
            <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">Login</button>
            <p class="mt-5 text-sm text-gray-600">Need an account? <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">Register</a></p>
        </form>
    </div>
</x-layouts.app>
