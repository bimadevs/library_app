<div class="card min-w-0">
    <div class="flex items-center justify-between gap-3">
        <h3 class="dashboard-panel-title">Denda belum lunas</h3>
        <span class="badge {{ $count ? 'badge-warning' : 'badge-primary' }}">{{ $count }}</span>
    </div>

    @if($fines->isEmpty())
        <p class="dashboard-empty"><x-workspace-icon name="report" /> Tidak ada denda yang perlu ditagih.</p>
    @else
        <div class="data-table-container mt-4" tabindex="0" aria-label="Denda belum lunas">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Jumlah</th>
                        <th>Alasan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fines as $fine)
                        <tr>
                            <td>
                                <div class="font-medium text-slate-900">{{ $fine->student->name }}</div>
                                <div class="text-xs text-slate-500">{{ $fine->student->nis }}</div>
                            </td>
                            <td>
                                <span class="font-medium text-rose-600">Rp {{ number_format($fine->amount, 0, ',', '.') }}</span>
                            </td>
                            <td>
                                @if($fine->type === 'late')
                                    <span class="badge badge-warning">Terlambat {{ $fine->days_overdue }} hari</span>
                                @else
                                    <span class="badge badge-danger">Buku Hilang</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="border-t border-slate-200 px-6 py-4 bg-slate-50 rounded-b-xl mt-px">
            <div class="flex justify-between items-center">
                <span class="text-sm font-medium text-slate-600">Total Denda Belum Lunas</span>
                <span class="font-bold text-lg text-rose-600">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
            </div>
        </div>
    @endif
    <a href="{{ route('reports.fines') }}" wire:navigate class="dashboard-report-link">
        Lihat laporan denda <x-workspace-icon name="arrow" />
    </a>
</div>
