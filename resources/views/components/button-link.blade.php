@props(['href', 'color' => 'primary', 'class' => ''])

<a href="{{ $href }}"
    {{ $attributes->merge([
        'class' => "px-4 py-2 rounded-lg text-white bg-{$color} hover:opacity-90 transition-colors " . $class,
    ]) }}>
    {{ $slot }}
</a>
