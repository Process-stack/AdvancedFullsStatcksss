@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="mt-1 text-sm text-gray-600">Browse and manage the institute course catalogue.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
            Add Course
        </a>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4 sm:p-5">
            <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">Search Courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..." class="block w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2.5 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
        </div>

        <div id="course-results"
             data-task-list
             data-type="course"
             data-url="{{ route('courses.search') }}"
             data-search-input="course-search"
             class="grid min-w-[600px] grid-cols-1 gap-4 p-4 md:grid-cols-2 md:p-5 lg:grid-cols-3">
            @forelse($courses as $course)
                <x-task-card :task="$course" />
            @empty
                <p class="col-span-full rounded-lg border border-gray-200 bg-white p-6 text-center text-gray-600">No courses found.</p>
            @endforelse
        </div>
    </div>

    <script src="{{ asset('js/tasks.js') }}" defer></script>
@endsection
