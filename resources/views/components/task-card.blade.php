<div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

    {{-- Task title and status --}}
    <div class="mb-3 flex items-start justify-between gap-3">

        <h3 class="text-lg font-bold text-gray-900">
            {{ $task->title }}
        </h3>

        @php
            $status = str_replace('-', '_', $task->status);
        @endphp

        <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold
            {{ $status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
            {{ $status === 'in_progress' ? 'bg-blue-100 text-blue-800' : '' }}
            {{ $status === 'completed' ? 'bg-green-100 text-green-800' : '' }}">
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>

    </div>

    {{-- Task description --}}
    <p class="mb-4 line-clamp-3 text-sm text-gray-600">
        {{ $task->description ?? 'No description provided.' }}
    </p>

    {{-- Due date --}}
    <p class="mb-4 text-sm text-gray-500">
        <span class="font-semibold">Due Date:</span>
        {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
    </p>

    {{-- Task actions --}}
    <div class="flex flex-wrap gap-2 border-t border-gray-100 pt-4">

        <a href="{{ route('tasks.show', $task) }}"
            class="rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">
            View
        </a>

        <a href="{{ route('tasks.edit', $task) }}"
            class="rounded-md bg-gray-600 px-3 py-2 text-sm text-white hover:bg-gray-700">
            Edit
        </a>

        <form action="{{ route('tasks.destroy', $task) }}"
            method="POST"
            onsubmit="return confirm('Delete this task?')">

            @csrf
            @method('DELETE')

            <button type="submit"
                class="rounded-md bg-red-600 px-3 py-2 text-sm text-white hover:bg-red-700">
                Delete
            </button>

        </form>

    </div>

</div>
