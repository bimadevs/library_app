<!DOCTYPE html>
<html lang="id" data-type="software">
<head>
    @include('layouts.head')
    <title>{{ $attributes->get('title', 'Perpustakaan') }} · SMK Mudita</title>
    @livewireStyles
</head>
<body class="workspace antialiased"
    x-data="{ sidebarOpen: false }"
    :class="{ 'workspace-collapsed': $store.sidebar.collapsed, 'workspace-menu-open': sidebarOpen }"
    @keydown.escape.window="if (sidebarOpen) sidebarOpen = false"
    @resize.window="if (window.innerWidth >= 1024) sidebarOpen = false">
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>

    @include('layouts.sidebar')

    <div class="workspace-overlay lg:hidden" x-cloak x-show="sidebarOpen" @click="sidebarOpen = false" aria-hidden="true"></div>

    <div class="workspace-main" :inert="sidebarOpen">
        <header class="workspace-topbar">
            <div class="workspace-topbar-inner">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" class="icon-button lg:hidden" @click="sidebarOpen = true"
                        :aria-expanded="sidebarOpen" aria-controls="workspace-sidebar" aria-label="Buka navigasi">
                        <x-workspace-icon name="menu" />
                    </button>
                    <span class="truncate text-sm font-semibold text-slate-700">Perpustakaan <span class="text-slate-400 mx-1">/</span> <span class="text-slate-600">Ruang petugas</span></span>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" class="workspace-account" aria-label="Menu akun"
                            :aria-expanded="open">
                            <span class="workspace-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name ?? 'P', 0, 1)) }}</span>
                            <span class="hidden max-w-36 truncate sm:inline">{{ auth()->user()->name ?? 'Petugas' }}</span>
                            <x-workspace-icon name="down" class="size-4" />
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" wire:navigate>Profil saya</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-3 text-left text-sm font-medium text-rose-700 hover:bg-rose-50">Keluar</button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </header>

        <main class="workspace-content" id="main-content" tabindex="-1">
            @isset($header)
                <div class="workspace-heading">{{ $header }}</div>
            @endisset

            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">{{ session('error') }}</div>
            @endif

            {{ $slot }}
        </main>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
