@props([
    'type' => 'button',
    'variant' => 'primary'
])

<button
    type="{{ $type }}"
    {{ $attributes->merge([
        'class' => 'rounded-lg px-4 py-2 font-medium transition-colors ' .
            ($variant === 'primary'
                ? 'bg-blue-600 text-white hover:bg-blue-700'
                : 'bg-gray-200 text-gray-800 hover:bg-gray-300')
    ]) }}>

    {{ $slot }}

</button>
