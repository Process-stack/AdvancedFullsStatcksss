@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
        <a href="{{ route('courses.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            Create Course
        </a>
    </div>

    <div class="mb-5">
        <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." class="w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
    </div>

    <div id="course-results" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($courses as $course)
            <x-task-card :task="$course" />
        @empty
            <p class="col-span-full rounded-lg border border-gray-200 bg-white p-6 text-center text-gray-600">No courses found.</p>
        @endforelse
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            return String(value)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();
            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`{{ route('courses.search') }}?${params.toString()}`, {
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Server returned ${response.status}`);
                }

                const courses = await response.json();
                courseResults.innerHTML = courses.length
                    ? courses.map(buildTableRow).join('')
                            : '<p class="col-span-full rounded-lg border border-gray-200 bg-white p-6 text-center text-gray-600">No courses found.</p>';
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML =
                    '<p class="col-span-full rounded-lg border border-red-200 bg-red-50 p-6 text-center text-red-700">Unable to load courses. Please try again.</p>';
                console.error('Course search failed:', error);
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const courseId = encodeURIComponent(course.id);
            const difficulty = String(course.difficulty).toLowerCase();
            const difficultyClasses = difficulty === 'easy'
                ? 'bg-blue-100 text-blue-800'
                : difficulty === 'medium'
                    ? 'bg-amber-100 text-amber-800'
                    : 'bg-red-100 text-red-800';
            const status = course.is_active
                ? '<span class="shrink-0 rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800">Active</span>'
                : '<span class="shrink-0 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">Inactive</span>';

            return `
                <article class="flex h-full flex-col rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="text-lg font-semibold text-gray-900">${escapeHtml(course.name)}</h2>
                        ${status}
                    </div>
                    <div class="mt-4 space-y-1 text-sm text-gray-600">
                        <p><span class="font-medium text-gray-800">Duration:</span> ${escapeHtml(course.duration)} weeks</p>
                        <p><span class="font-medium text-gray-800">Fee:</span> Rs. ${Number(course.fee).toFixed(2)}</p>
                        <p><span class="font-medium text-gray-800">Difficulty:</span> <span class="rounded-full px-2 py-0.5 text-xs font-medium ${difficultyClasses}">${escapeHtml(difficulty)}</span></p>
                    </div>
                    <div class="mt-auto flex flex-wrap items-center gap-3 pt-5">
                        <a href="/courses/${courseId}" class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">View</a>
                        <a href="/courses/${courseId}/edit" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Edit</a>
                        <form action="/courses/${courseId}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken || '')}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="rounded-md border border-red-200 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Delete</button>
                        </form>
                    </div>
                </article>
            `;
        }
    </script>
@endsection
