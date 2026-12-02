@php
    $navigation = [
        'Meja layanan' => [
            ['Ringkasan', 'home', 'dashboard', 'dashboard'],
            ['Peminjaman', 'loan', 'transactions.loans.create', 'transactions.loans.*'],
            ['Pengembalian', 'return', 'transactions.returns.create', 'transactions.returns.*'],
            ['Buku Tamu', 'visit', 'visitors.check-in', 'visitors.check-in'],
        ],
        'Pengelolaan' => [
            ['Koleksi Buku', 'book', null, ['books.*', 'book-copies.*'], [
                ['Katalog Buku', 'books.index', ['books.index', 'books.show', 'books.edit', 'book-copies.*']],
                ['Tambah Buku', 'books.create'],
                ['Impor Buku', 'books.import'],
                ['Buat Barcode', 'books.barcode'],
                ['Cetak Label', 'books.label'],
            ]],
            ['Data Siswa', 'users', null, 'students.*', [
                ['Daftar Siswa', 'students.index', ['students.index', 'students.show', 'students.edit']],
                ['Tambah Siswa', 'students.create'],
                ['Impor Siswa', 'students.import'],
                ['Kenaikan Kelas', 'students.promotion'],
            ]],
            ['Laporan', 'report', null, 'reports.*', [
                ['Kunjungan', 'reports.visitors'],
                ['Peminjaman', 'reports.loans'],
                ['Denda', 'reports.fines'],
                ['Buku', 'reports.books'],
            ]],
        ],
        'Administrasi' => [
            ['Data Master', 'master', null, 'master.*', [
                ['Tahun Ajaran', 'master.academic-years.index', 'master.academic-years.*'],
                ['Kelas', 'master.classes.index', 'master.classes.*'],
                ['Jurusan', 'master.majors.index', 'master.majors.*'],
                ['Klasifikasi DDC', 'master.classifications.index', 'master.classifications.*'],
                ['Subklasifikasi', 'master.sub-classifications.index', 'master.sub-classifications.*'],
                ['Penerbit', 'master.publishers.index', 'master.publishers.*'],
                ['Kategori', 'master.categories.index', 'master.categories.*'],
                ['Sumber Buku', 'master.book-sources.index', 'master.book-sources.*'],
                ['Pengaturan Denda', 'master.fine-settings.index', 'master.fine-settings.*'],
            ]],
            ['Pengaturan', 'settings', 'settings.index', 'settings.*'],
            ['Unduh Cadangan', 'download', 'backup.download', 'backup.download'],
        ],
    ];

    $schoolName = $librarySetting->display_name ?? 'SMK Mudita Singkawang';
@endphp

<aside class="workspace-sidebar" id="workspace-sidebar" aria-label="Navigasi petugas" x-trap.noscroll="sidebarOpen">
    <div class="workspace-sidebar-head">
        <a href="{{ route('dashboard') }}" wire:navigate class="workspace-brand" aria-label="Perpustakaan {{ $schoolName }}">
            <x-school-mark :settings="$librarySetting ?? null" />
            <span class="rail-label min-w-0">
                <strong class="block truncate">Perpustakaan</strong>
                <span class="block truncate text-xs" title="{{ $schoolName }}">{{ $schoolName }}</span>
            </span>
        </a>
        <button type="button" class="icon-button lg:hidden" @click="sidebarOpen = false" aria-label="Tutup navigasi">
            <x-workspace-icon name="close" />
        </button>
    </div>

    <nav class="workspace-nav" aria-label="Menu utama">
        @foreach ($navigation as $section => $items)
            <div class="workspace-nav-group">
                <p class="workspace-nav-label rail-label">{{ $section }}</p>

                @foreach ($items as $item)
                    @php
                        [$label, $icon, $route, $pattern] = $item;
                        $children = $item[4] ?? [];
                        $active = request()->routeIs(...(array) $pattern);
                    @endphp

                    @if ($route)
                        <a href="{{ route($route) }}" @if ($route !== 'backup.download') wire:navigate @endif
                            @class(['workspace-nav-link', 'is-active' => $active]) title="{{ $label }}"
                            @if ($active) aria-current="{{ request()->routeIs($route) ? 'page' : 'location' }}" @endif>
                            <x-workspace-icon :name="$icon" />
                            <span class="rail-label">{{ $label }}</span>
                        </a>
                    @else
                        <div x-data="{ expanded: @js($active) }">
                            <button type="button" @class(['workspace-nav-link', 'is-active' => $active])
                                @click="if ($store.sidebar.collapsed && !sidebarOpen) { $store.sidebar.toggle(); expanded = true } else { expanded = !expanded }"
                                :aria-expanded="expanded && (!$store.sidebar.collapsed || sidebarOpen)"
                                aria-controls="nav-{{ $icon }}" title="{{ $label }}">
                                <x-workspace-icon :name="$icon" />
                                <span class="rail-label flex-1">{{ $label }}</span>
                                <x-workspace-icon name="down" class="rail-label size-4" ::class="{ 'rotate-180': expanded }" />
                            </button>
                            <div id="nav-{{ $icon }}" class="workspace-subnav" x-cloak x-show="expanded && (!$store.sidebar.collapsed || sidebarOpen)">
                                @foreach ($children as $child)
                                    @php
                                        [$childLabel, $childRoute] = $child;
                                        $childActive = request()->routeIs(...(array) ($child[2] ?? $childRoute));
                                    @endphp
                                    <a href="{{ route($childRoute) }}" wire:navigate @class(['is-active' => $childActive])
                                        @if ($childActive) aria-current="{{ request()->routeIs($childRoute) ? 'page' : 'location' }}" @endif>{{ $childLabel }}</a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endforeach
    </nav>

    <div class="workspace-sidebar-foot hidden lg:block">
        <button type="button" class="workspace-nav-link" @click="$store.sidebar.toggle()"
            :aria-label="$store.sidebar.collapsed ? 'Lebarkan menu' : 'Ringkas menu'"
            :title="$store.sidebar.collapsed ? 'Lebarkan menu' : 'Ringkas menu'">
            <x-workspace-icon name="collapse" />
            <span class="rail-label">Ringkas menu</span>
        </button>
    </div>
</aside>
