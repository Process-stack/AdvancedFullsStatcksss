<nav class="w-full bg-slate-900 px-4 py-5 text-white md:flex md:w-64 md:flex-none md:flex-col md:px-5">
    <a href="{{ url('/') }}" class="block text-lg font-bold tracking-wide">Training Institute</a>

    <div class="mt-5 flex flex-col gap-1">
        @guest
            <a href="{{ route('register') }}" class="block rounded-md px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('register') ? 'bg-slate-800' : '' }}">Register</a>
            <a href="{{ route('login') }}" class="block rounded-md px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('login') ? 'bg-slate-800' : '' }}">Login</a>
        @endguest

        @auth
            <a href="{{ route('students.index') }}" class="block rounded-md px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('students.*') ? 'bg-slate-800' : '' }}">Students</a>
            <a href="{{ route('courses.index') }}" class="block rounded-md px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('courses.*') ? 'bg-slate-800' : '' }}">Courses</a>

            <div class="mt-4 border-t border-slate-700 pt-4">
                <p class="px-3 text-sm text-slate-300">{{ auth()->user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="block w-full rounded-md px-3 py-2 text-left text-white hover:bg-slate-800">Log Out</button>
                </form>
            </div>
        @endauth
    </div>
</nav>
