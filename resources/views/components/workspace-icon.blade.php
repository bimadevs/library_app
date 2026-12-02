@props(['name'])

@php
    $paths = [
        'home' => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
        'loan' => 'M4 7h15m-5-5 5 5-5 5M4 12v6a2 2 0 0 0 2 2h13',
        'return' => 'M20 7H5m5-5L5 7l5 5m10 0v6a2 2 0 0 1-2 2H5',
        'book' => 'M12 6v14m0-14C9 4 5 4 2 5v14c3-1 7-1 10 1 3-2 7-2 10-1V5c-3-1-7-1-10 1Z',
        'users' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m20 0v-2a4 4 0 0 0-3-3.87M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7-7.87a4 4 0 0 1 0 7.74',
        'report' => 'M6 3h8l4 4v14H6z m8 0v5h5 M9 17v-3m3 3v-6m3 6v-4',
        'master' => 'M12 12c5 0 9-1.8 9-4s-4-4-9-4-9 1.8-9 4 4 4 9 4Zm9-4v8c0 2.2-4 4-9 4s-9-1.8-9-4V8m18 4c0 2.2-4 4-9 4s-9-1.8-9-4',
        'settings' => 'M4 7h16M4 17h16M8 4v6m8 4v6',
        'download' => 'M12 3v12m-4-4 4 4 4-4M5 16v4h14v-4',
        'visit' => 'M4 4h16v16H4z M8 4v16m3-11h6m-6 4h6',
        'menu' => 'M4 6h16M4 12h16M4 18h16',
        'close' => 'm6 6 12 12M18 6 6 18',
        'collapse' => 'M4 4h16v16H4z M9 4v16',
        'down' => 'm6 9 6 6 6-6',
        'arrow' => 'M4 12h16m-6-6 6 6-6 6',
        'calendar' => 'M4 6h16v15H4z M4 10h16M8 3v5m8-5v5',
        'scan' => 'M4 8V4h4m8 0h4v4m0 8v4h-4m-8 0H4v-4m0-4h16',
        'search' => 'm21 21-5-5m2-5a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z',
        'check' => 'm5 12 4 4L19 6',
    ];
@endphp

<svg {{ $attributes->merge(['class' => 'workspace-icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor"
    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="{{ $paths[$name] }}" />
</svg>
