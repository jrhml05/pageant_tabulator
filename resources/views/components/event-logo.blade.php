@php
    $path = 'assets/img/logo.png';
@endphp

{{--
    The organizer's mark, always beside the event name, so it is decorative (empty alt). Renders nothing
    until public/assets/img/logo.png is in place. A dark logo fades into the dark theme's surface, so there
    it sits on a small white tile.
--}}
@if (is_file(public_path($path)))
    <img src="{{ asset($path) }}?v={{ filemtime(public_path($path)) }}" alt="" decoding="async"
        {{ $attributes->merge(['class' => 'w-auto shrink-0 rounded-md dark:bg-white dark:px-1.5 dark:py-1']) }}>
@endif
