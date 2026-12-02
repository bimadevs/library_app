<div class="card min-w-0">
    <div class="flex items-center justify-between gap-3">
        <h3 class="dashboard-panel-title">Jatuh tempo hari ini</h3>
        <span class="badge {{ $count ? 'badge-warning' : 'badge-primary' }}">{{ $count }}</span>
    </div>

    @if($loans->isEmpty())
        <p class="dashboard-empty"><x-workspace-icon name="calendar" /> Tidak ada pinjaman yang jatuh tempo hari ini.</p>
    @else
        <div class="data-table-container mt-4" tabindex="0" aria-label="Jatuh tempo hari ini">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Jatuh Tempo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($loans as $loan)
                        <tr>
                            <td>
                                <div class="font-medium text-slate-900">{{ $loan->student->name }}</div>
                                <div class="text-xs text-slate-500">{{ $loan->student->nis }}</div>
                            </td>
                            <td>
                                <div class="font-medium text-slate-900">{{ $loan->bookCopy->book->title }}</div>
                                <div class="text-xs text-slate-500">{{ $loan->bookCopy->barcode }}</div>
                            </td>
                            <td>
                                <span class="badge badge-warning">{{ $loan->due_date->format('d/m/Y') }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
    <a href="{{ route('reports.loans') }}" wire:navigate class="dashboard-report-link">
        Lihat laporan pinjaman <x-workspace-icon name="arrow" />
    </a>
</div>
