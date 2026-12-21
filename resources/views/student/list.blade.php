<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="mt-1 text-sm text-gray-600">Browse and manage registered students.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
            Add Student
        </a>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4 sm:p-5">
            <label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">Search Students</label>
            <input type="search" id="student-search" placeholder="Search by name, email or phone..." class="block w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
        </div>

        <div id="student-table-body"
             data-task-list
             data-type="student"
             data-url="{{ route('students.data') }}"
             data-search-input="student-search"
             data-paginated="true"
             data-previous="student-previous"
             data-next="student-next"
             data-page-label="student-page"
             class="grid min-w-[600px] grid-cols-1 gap-4 p-4 md:grid-cols-2 md:p-5 lg:grid-cols-3">
            <p class="col-span-full rounded-lg border border-gray-200 bg-white p-6 text-center text-gray-600">No students found.</p>
        </div>
    </div>

    <div class="mt-6 flex items-center justify-center gap-4">
        <button type="button" id="student-previous" disabled class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
        <span id="student-page" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="student-next" disabled class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
    </div>

    <script src="{{ asset('js/tasks.js') }}" defer></script>
</x-layouts.app>
