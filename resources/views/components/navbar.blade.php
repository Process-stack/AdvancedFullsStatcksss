<nav class="w-full bg-gray-900 px-4 py-4 text-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-lg font-bold tracking-wide text-white">Training Institute</a>

        <div class="flex flex-col gap-1 md:flex-row md:items-center md:gap-2">
        @guest
            <a href="{{ route('register') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('register') ? 'bg-gray-800' : '' }}">Register</a>
            <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('login') ? 'bg-gray-800' : '' }}">Login</a>
        @endguest

        @auth
            <a href="{{ route('students.index') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('students.*') ? 'bg-gray-800' : '' }}">Students</a>
            <a href="{{ route('courses.index') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('courses.*') ? 'bg-gray-800' : '' }}">Courses</a>

            <div class="mt-2 border-t border-gray-700 pt-2 md:ml-2 md:mt-0 md:border-l md:border-t-0 md:pl-3 md:pt-0">
                <p class="px-3 py-1 text-sm text-gray-300">{{ auth()->user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full cursor-pointer rounded-md px-3 py-2 text-left text-sm font-medium text-white hover:bg-gray-800 md:text-center">Log Out</button>
                </form>
            </div>
        @endauth
        </div>
    </div>
</nav>
