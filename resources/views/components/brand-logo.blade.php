@props([
    'class' => 'h-10 w-10',
    'src' => 'brand/bluriz-logo.svg',
])

<img src="{{ asset($src) }}" alt="Bluriz Commerce" class="{{ $class }}">
