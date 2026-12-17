<x-layouts.app title="All Tasks">

    <x-page-header
        title="All Tasks"
        description="Manage and track your tasks">
        <a href="{{ route('tasks.create') }}"
            class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
            + Create Task
        </a>
    </x-page-header>

    @if(session('success'))
        <x-alert>
            {{ session('success') }}
        </x-alert>
    @endif

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">

        @forelse($tasks as $task)

            <x-task-card :task="$task" />

        @empty

            <div class="col-span-full rounded-xl border border-gray-200 bg-white p-8 text-center shadow-sm">
                <h3 class="text-lg font-semibold text-gray-800">
                    No tasks found
                </h3>

                <p class="mt-2 text-gray-500">
                    Create your first task to get started.
                </p>
            </div>

        @endforelse

    </div>

</x-layouts.app>
