@props(['task'])

<article class="flex h-full flex-col rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
    <div class="flex items-start justify-between gap-3">
        <h2 class="text-lg font-semibold text-gray-900">{{ $task->name }}</h2>
        @if($task->is_active)
            <span class="shrink-0 rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800">Active</span>
        @else
            <span class="shrink-0 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">Inactive</span>
        @endif
    </div>

    @if(!empty($task->description))
        <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-gray-600">{{ $task->description }}</p>
    @endif

    <div class="mt-4 space-y-1 text-sm text-gray-600">
        <p><span class="font-medium text-gray-800">Duration:</span> {{ $task->duration }} weeks</p>
        <p><span class="font-medium text-gray-800">Fee:</span> Rs. {{ number_format($task->fee, 2) }}</p>
        <p>
            <span class="font-medium text-gray-800">Difficulty:</span>
            @if($task->difficulty === 'easy')
                <span class="rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800">Easy</span>
            @elseif($task->difficulty === 'medium')
                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">Medium</span>
            @else
                <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800">Hard</span>
            @endif
        </p>
    </div>

    <div class="mt-auto flex flex-wrap items-center gap-3 pt-5">
        <a href="{{ route('courses.show', $task) }}" class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">View</a>
        <a href="{{ route('courses.edit', $task) }}" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Edit</a>
        <x-delete-form :action="route('courses.destroy', $task)" />
    </div>
</article>
