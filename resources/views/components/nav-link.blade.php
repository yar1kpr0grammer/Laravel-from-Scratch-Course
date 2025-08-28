@props(['active' => false, 'url' => '/', 'activeClass' => ''])

<a href="{{ $url }}" {{ $attributes->merge(['class' => $active ? $activeClass : '']) }}>
    {{ $slot }}
</a>
