<x-layouts.app title="Task Details">

    <x-page-header
        title="Task Details"
        description="View information about this task">

        <a href="{{ route('tasks.edit', $task) }}"
            class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
            Edit Task
        </a>

    </x-page-header>

    <div class="max-w-3xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <h2 class="mb-6 text-2xl font-bold text-gray-900">
            {{ $task->title }}
        </h2>

        <div class="mb-5">
            <h3 class="mb-2 text-sm font-semibold text-gray-500">
                Description
            </h3>

            <p class="text-gray-800">
                {{ $task->description ?? 'No description provided.' }}
            </p>
        </div>

        <div class="mb-5">
            <h3 class="mb-2 text-sm font-semibold text-gray-500">
                Status
            </h3>

            @php
                $status = str_replace('-', '_', $task->status);
            @endphp

            <span class="inline-block rounded-full px-3 py-1 text-sm font-semibold
                {{ $status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                {{ $status === 'in_progress' ? 'bg-blue-100 text-blue-800' : '' }}
                {{ $status === 'completed' ? 'bg-green-100 text-green-800' : '' }}">
                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
            </span>
        </div>

        <div class="mb-5">
            <h3 class="mb-2 text-sm font-semibold text-gray-500">
                Due Date
            </h3>

            <p class="text-gray-800">
                {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
            </p>
        </div>

        <div class="mb-6">
            <h3 class="mb-2 text-sm font-semibold text-gray-500">
                Created At
            </h3>

            <p class="text-gray-800">
                {{ $task->created_at->format('M d, Y H:i') }}
            </p>
        </div>

        <a href="{{ route('tasks.index') }}"
            class="inline-block rounded-md bg-gray-600 px-4 py-2 text-white hover:bg-gray-700">
            Back to Tasks
        </a>

    </div>

</x-layouts.app>
