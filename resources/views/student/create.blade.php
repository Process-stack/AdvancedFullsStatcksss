<x-layouts.app title="Create Student">
    @include('partials.errors')

    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Create Student</h1>

        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <x-students.form :student="new \App\Models\Student()" />

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">Create Student</button>
                <a href="{{ route('students.index') }}" class="rounded-md border border-gray-300 px-4 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
