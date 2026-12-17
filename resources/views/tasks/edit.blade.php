<x-layouts.app title="Edit Task">

    <x-page-header
        title="Edit Task"
        description="Update the details of your task" />

    <div class="max-w-2xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <form action="{{ route('tasks.update', $task) }}"
            method="POST">

            @csrf
            @method('PUT')

            <x-form.input
                label="Task Title"
                name="title"
                :value="$task->title" />

            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Description
                </label>

                <textarea name="description"
                    rows="4"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">{{ old('description', $task->description) }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">

                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Status
                </label>

                <select name="status"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">

                    @foreach([
                        'pending' => 'Pending',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed'
                    ] as $value => $label)

                        <option value="{{ $value }}"
                            @selected(old('status', $task->status) === $value)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

            </div>

            <x-form.input
                label="Due Date"
                name="due_date"
                type="date"
                :value="$task->due_date?->format('Y-m-d') ?? ''" />

            <div class="mt-6 flex flex-wrap gap-3">

                <x-button type="submit">
                    Update Task
                </x-button>

                <a href="{{ route('tasks.index') }}"
                    class="rounded-md bg-gray-200 px-4 py-2 text-gray-800 hover:bg-gray-300">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>
