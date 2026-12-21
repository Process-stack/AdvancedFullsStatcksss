<x-layouts.app title="Register">
    <h1>Register</h1>

    @include('partials.errors')

    <form method="POST" action="{{ route('register') }}" class="mt-4 max-w-md">
        @csrf
        <div class="mb-4">
            <label for="name" class="mb-2 block text-sm font-medium text-gray-700">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
        </div>
        <div class="mb-4">
            <label for="email" class="mb-2 block text-sm font-medium text-gray-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
        </div>
        <div class="mb-4">
            <label for="password" class="mb-2 block text-sm font-medium text-gray-700">Password</label>
            <input id="password" type="password" name="password" required
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
        </div>
        <div class="mb-4">
            <label for="password_confirmation" class="mb-2 block text-sm font-medium text-gray-700">Password Confirmation</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
        </div>
        <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Register</button>
    </form>
</x-layouts.app>
