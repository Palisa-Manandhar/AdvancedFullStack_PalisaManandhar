@props([
    'type' => 'success'
])

<div class="mb-4 rounded-lg border p-4
    {{ $type === 'success' ? 'border-green-200 bg-green-100 text-green-800' : '' }}
    {{ $type === 'error' ? 'border-red-200 bg-red-100 text-red-800' : '' }}">
    {{ $slot }}
</div>