<!DOCTYPE html>
<html lang="id" data-type="software">
<head>
    @include('layouts.head')
    <title>Buku Tamu · SMK Mudita</title>
    @livewireStyles
</head>
<body class="kiosk-layout antialiased">
    <header class="kiosk-topbar">
        <div class="kiosk-header-inner">
            <a href="{{ route('dashboard') }}" wire:navigate class="workspace-brand" aria-label="Kembali ke ringkasan perpustakaan">
                <x-school-mark :settings="$librarySetting ?? null" />
                <span class="min-w-0">
                    <strong class="block">Perpustakaan</strong>
                    <span class="block text-xs">{{ $librarySetting->display_name ?? 'SMK Mudita Singkawang' }}</span>
                </span>
            </a>
            <div class="kiosk-clock">
                <time class="text-lg font-bold tabular-nums" id="clock">{{ now()->format('H:i') }}</time>
                <span class="block text-xs">{{ now()->locale('id')->translatedFormat('j F Y') }}</span>
            </div>
        </div>
    </header>

    <main class="kiosk-content">
        {{ $slot }}
    </main>

    @livewireScripts
    <script>
        {
            const clock = document.getElementById('clock');
            const format = new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit' });
            const updateClock = () => {
                clock.textContent = format.format(new Date()).replace('.', ':');
            };
            updateClock();
            const ticker = setInterval(updateClock, 1000);
            document.addEventListener('livewire:navigating', () => clearInterval(ticker), { once: true });
        }
    </script>
</body>
</html>
