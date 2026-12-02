<x-app-layout title="Peminjaman buku">
    <x-slot name="header">
        <h1>Peminjaman buku</h1>
        <p class="mt-2 text-sm text-slate-600">Pilih siswa, tambahkan buku, lalu simpan peminjaman.</p>
    </x-slot>

    <livewire:transaction.loan-form />
</x-app-layout>
