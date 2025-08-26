<button type="{{ $type ?? 'submit' }}"
    {{ $attributes->merge([
        'class' =>
            'inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-sm text-white shadow-md hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200 ease-in-out',
    ]) }}>
    {{ $slot }}
</button>
