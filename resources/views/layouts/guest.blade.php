<!DOCTYPE html>
<html lang="id" data-type="software">
@php
    $schoolName = $librarySetting->display_name ?? 'SMK Mudita Singkawang';
    $isLogin = $attributes->get('variant') === 'login';
@endphp
<head>
    @include('layouts.head')
    <title>{{ $isLogin ? 'Masuk' : 'Akun petugas' }} · {{ $schoolName }}</title>
</head>
<body @class(['guest-layout antialiased', 'guest-layout--login' => $isLogin])>
    <a class="skip-link" href="#guest-content">Lewati ke formulir</a>

    @unless ($isLogin)
        <div class="guest-visual" aria-hidden="true">
            <div class="guest-visual-copy">
                <p>Perpustakaan</p>
                <strong>{{ $schoolName }}</strong>
            </div>
        </div>
    @endunless

    <main class="guest-main" id="guest-content" tabindex="-1">
        <div class="guest-form">
            <a href="{{ route('login') }}" class="guest-brand">
                <x-school-mark :settings="$librarySetting ?? null" />
                <div class="min-w-0 break-words">
                    <strong class="block">Perpustakaan</strong>
                    <span class="block text-sm text-slate-600">{{ $schoolName }}</span>
                </div>
            </a>

            {{ $slot }}
        </div>

        @if ($isLogin)
            <div class="login-visual">
                <img class="login-art" src="{{ asset('images/mudita-books.webp') }}" alt="" width="1360" height="907"
                    fetchpriority="high">
            </div>
        @endif
    </main>
</body>
</html>
