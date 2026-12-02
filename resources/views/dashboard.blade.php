<x-app-layout title="Ringkasan">
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-x-5 gap-y-3">
            <h1>Ringkasan perpustakaan</h1>
            <time datetime="{{ now()->toDateString() }}" class="workspace-date">
                <x-workspace-icon name="calendar" />
                {{ now()->locale('id')->translatedFormat('l, j F Y') }}
            </time>
        </div>
    </x-slot>

    <div class="dashboard">
        <section class="dashboard-hero" aria-labelledby="desk-title">
            <div class="dashboard-hero-copy">
                <h2 id="desk-title">Meja layanan</h2>
                <p>Catat buku yang dipinjam atau dikembalikan siswa.</p>
                <div class="dashboard-hero-actions">
                    <a href="{{ route('transactions.loans.create') }}" class="btn btn-gold" wire:navigate>
                        <x-workspace-icon name="loan" /> Catat peminjaman
                    </a>
                    <a href="{{ route('transactions.returns.create') }}" class="btn btn-on-dark" wire:navigate>
                        <x-workspace-icon name="return" /> Catat pengembalian
                    </a>
                </div>
            </div>
        </section>

        <section aria-labelledby="statistics-title">
            <h2 class="dashboard-section-heading" id="statistics-title">Koleksi dan aktivitas</h2>
            <div class="dashboard-stats">
                <livewire:dashboard.statistics-card title="Eksemplar buku" :value="$statistics['total_books']" icon="book" />
                <livewire:dashboard.statistics-card title="Judul buku" :value="$statistics['total_titles']" icon="collection" />
                <livewire:dashboard.statistics-card title="Siswa aktif" :value="$statistics['active_students']" icon="users" />
                <livewire:dashboard.statistics-card title="Peminjaman aktif" :value="$statistics['active_loans']" icon="exchange" />
            </div>
        </section>

        <div class="dashboard-overview">
            <section class="dashboard-followup" aria-labelledby="followup-title">
                <h2 id="followup-title" class="sr-only">Perlu ditindaklanjuti</h2>
                <livewire:dashboard.due-today-table />
                <livewire:dashboard.unpaid-fines-table />
            </section>

            <section class="card chart-panel min-w-0" aria-labelledby="chart-title">
                <div class="flex items-center justify-between gap-3">
                    <h2 id="chart-title" class="dashboard-panel-title">Tren peminjaman</h2>
                    <span class="badge badge-primary">{{ now()->year }}</span>
                </div>

                <div class="dashboard-chart" x-data="libraryChart(@js($statistics['monthly_loans']))">
                    <canvas x-ref="canvas" aria-hidden="true"></canvas>
                </div>

                <details class="dashboard-chart-details">
                    <summary>Jumlah per bulan</summary>
                    <dl class="grid grid-cols-2 gap-x-6 gap-y-2 pt-3 sm:grid-cols-3 text-sm">
                        @foreach (array_values($statistics['monthly_loans']) as $index => $count)
                            <div class="flex justify-between gap-2">
                                <dt>{{ now()->locale('id')->startOfYear()->addMonths($index)->translatedFormat('M') }}</dt>
                                <dd class="font-semibold tabular-nums">{{ number_format($count, 0, ',', '.') }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </details>
            </section>

        </div>

        <div class="dashboard-rankings">
            @foreach (['Kategori terpopuler' => $statistics['popular_categories'], 'Kelas paling aktif' => $statistics['top_classes']] as $title => $ranking)
                <section class="card min-w-0">
                    <h2 class="dashboard-panel-title">{{ $title }}</h2>
                    @if ($ranking->isEmpty())
                        <p class="dashboard-empty">Belum ada data peminjaman.</p>
                    @else
                        <ol class="dashboard-ranking-list">
                            @foreach ($ranking as $entry)
                                <li>
                                    <div class="flex items-baseline justify-between gap-4 text-sm">
                                        <span class="min-w-0 break-words">{{ $entry->name }}</span>
                                        <span class="shrink-0 font-semibold tabular-nums">{{ number_format($entry->loans_count, 0, ',', '.') }}</span>
                                    </div>
                                    <meter value="{{ $entry->loans_count }}" max="{{ max(1, $ranking->max('loans_count')) }}" aria-hidden="true"></meter>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>
