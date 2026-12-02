<div class="kiosk-grid" x-data>
    <section class="card kiosk-scan" aria-labelledby="kiosk-title">
        <div class="kiosk-scan-intro">
            <span class="kiosk-scan-icon"><x-workspace-icon name="scan" /></span>
            <div>
                <h1 id="kiosk-title">Buku tamu perpustakaan</h1>
                <p>Pindai kartu anggota atau ketik Nomor Induk Siswa (NIS).</p>
            </div>
        </div>

        <form wire:submit="checkIn" class="mt-7 space-y-4">
            <div>
                <label for="visitor-nis" class="form-label">Nomor Induk Siswa (NIS)</label>
                <input id="visitor-nis" type="text" inputmode="numeric" wire:model="nis"
                    class="form-input kiosk-input" autofocus autocomplete="off" x-ref="scanner"
                    @error('nis') aria-invalid="true" aria-describedby="visitor-nis-error" @enderror>
                @error('nis')
                    <p class="form-error" id="visitor-nis-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="kiosk-actions">
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="checkIn">
                    <span wire:loading.remove wire:target="checkIn">Catat kunjungan</span>
                    <span wire:loading wire:target="checkIn">Mencatat kunjungan…</span>
                    <x-workspace-icon name="arrow" />
                </button>
                <button type="button" class="btn btn-secondary" wire:click="$set('showSearchModal', true)">
                    <x-workspace-icon name="search" /> Cari nama siswa
                </button>
            </div>
        </form>

        <div role="status" aria-live="polite" @visitor-checked-in.window="$nextTick(() => $refs.scanner.focus())">
            @if ($lastVisitor)
                <div class="alert alert-success mt-5 mb-0">
                    <x-workspace-icon name="check" />
                    <div>
                        <p class="font-semibold">Kunjungan tercatat</p>
                        <p class="text-sm break-words">{{ $lastVisitor->name }} · {{ $lastVisitor->class->name ?? 'Kelas belum diisi' }}</p>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="card min-w-0" aria-labelledby="visitors-title">
        <div class="flex items-center justify-between gap-3">
            <h2 id="visitors-title" class="dashboard-panel-title">Kunjungan terbaru</h2>
            <span class="badge badge-primary">Hari ini</span>
        </div>

        <ul class="kiosk-visitors">
            @forelse ($recentVisitors as $visitor)
                <li class="flex items-center gap-3">
                    <img src="{{ $visitor->student->photo_url }}" alt="" width="40" height="40" class="size-10 shrink-0 rounded-full bg-slate-100 object-cover">
                    <div class="min-w-0 flex-1">
                        <p class="break-words text-sm font-semibold">{{ $visitor->student->name }}</p>
                        <p class="text-xs text-slate-600">{{ $visitor->student->class->name ?? 'Kelas belum diisi' }}</p>
                    </div>
                    <time datetime="{{ $visitor->created_at->toIso8601String() }}" class="text-sm tabular-nums text-slate-600">{{ $visitor->created_at->format('H:i') }}</time>
                </li>
            @empty
                <li class="dashboard-empty">
                    <x-workspace-icon name="visit" />
                    Belum ada kunjungan hari ini.
                </li>
            @endforelse
        </ul>
    </section>

    @if ($showSearchModal)
        <div class="kiosk-dialog-backdrop" x-data x-trap.inert.noscroll="true"
            @keydown.escape.stop="$wire.set('showSearchModal', false)">
            <section class="card kiosk-dialog" role="dialog" aria-modal="true" aria-labelledby="search-title">
                <div class="flex items-center justify-between gap-4">
                    <h2 id="search-title" class="dashboard-panel-title">Cari siswa</h2>
                    <button type="button" wire:click="$set('showSearchModal', false)" class="icon-button" aria-label="Tutup pencarian">
                        <x-workspace-icon name="close" />
                    </button>
                </div>

                <div class="mt-3">
                    <label for="visitor-search" class="form-label">Nama atau NIS</label>
                    <input id="visitor-search" type="search" wire:model.live.debounce.300ms="searchQuery"
                        class="form-input" placeholder="Ketik minimal 2 karakter" autofocus autocomplete="off">
                </div>

                <div class="kiosk-search-results" aria-live="polite">
                    @forelse ($searchResults as $student)
                        <button type="button" wire:click="selectStudent({{ $student->id }})"
                            wire:loading.attr="disabled" wire:target="selectStudent"
                            class="kiosk-search-result" wire:key="visitor-search-{{ $student->id }}">
                            <span class="min-w-0">
                                <strong class="block break-words text-sm">{{ $student->name }}</strong>
                                <span class="text-xs text-slate-600">{{ $student->nis }} · {{ $student->class->name ?? 'Kelas belum diisi' }}</span>
                            </span>
                            <x-workspace-icon name="arrow" />
                        </button>
                    @empty
                        <p class="text-sm text-slate-600">{{ strlen($searchQuery) >= 2 ? 'Siswa tidak ditemukan. Coba nama atau NIS lain.' : 'Pilih siswa dari hasil pencarian untuk mencatat kunjungan.' }}</p>
                    @endforelse
                </div>
            </section>
        </div>
    @endif
</div>
