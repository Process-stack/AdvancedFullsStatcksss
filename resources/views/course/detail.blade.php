@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('courses.edit', $course) }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Edit Course</a>
                <a href="{{ route('courses.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Back to Courses</a>
            </div>
        </div>

        <dl class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-5">
            <div>
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 text-gray-900">{{ $course->id }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 font-medium text-gray-900">{{ $course->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                <dd class="mt-1 text-gray-900">{{ $course->duration }} weeks</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                <dd class="mt-1 text-gray-900">Rs. {{ number_format($course->fee, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                <dd class="mt-1 text-gray-900">{{ ucfirst($course->difficulty) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Active</dt>
                <dd class="mt-1 text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 leading-relaxed text-gray-700">{{ $course->description }}</dd>
            </div>
        </dl>
    </div>
@endsection
