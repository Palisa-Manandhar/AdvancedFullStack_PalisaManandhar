@props([
    'title',
    'description' => null
])

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            {{ $title }}
        </h1>

        @if($description)
            <p class="mt-1 text-sm text-gray-600">
                {{ $description }}
            </p>
        @endif
    </div>

    <div class="shrink-0">
        {{ $slot }}
    </div>

</div>
