@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Course</h1>

        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')

            @include('course._form')

            <div class="mt-6 flex items-center gap-3">
                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Update Course</button>
                <a href="{{ route('courses.show', $course) }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
            </div>
        </form>
    </div>
@endsection
