@props(['settings' => null, 'alt' => ''])

<img src="{{ $settings?->logo_url ?? asset('images/mudita-mark.webp') }}" alt="{{ $alt }}"
    width="48" height="48" {{ $attributes->merge(['class' => 'school-mark']) }}>
