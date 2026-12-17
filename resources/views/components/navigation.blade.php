<aside class="w-full bg-gray-900 text-white md:w-64 md:min-h-screen">

    <div class="border-b border-gray-700 px-6 py-5">
        <h2 class="text-xl font-bold">
            Task Manager
        </h2>
    </div>

    <nav class="space-y-2 p-4">

        <a href="{{ route('tasks.index') }}"
            class="block rounded-lg px-4 py-3 transition-colors
            {{ request()->routeIs('tasks.index') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            Tasks
        </a>

        <a href="{{ route('tasks.create') }}"
            class="block rounded-lg px-4 py-3 transition-colors
            {{ request()->routeIs('tasks.create') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            Create Task
        </a>

    </nav>

</aside>
