<x-app-layout title="Identitas perpustakaan">
    <x-slot name="header">
        <h1>Identitas perpustakaan</h1>
        <p class="mt-2 text-sm text-slate-600">Atur nama, alamat, dan logo sekolah.</p>
    </x-slot>

    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="card max-w-3xl space-y-5">
        @csrf
        @method('PUT')

        <div>
            <x-input-label for="school_name" value="Nama sekolah atau perpustakaan" />
            <x-text-input id="school_name" name="school_name" type="text" :value="old('school_name', $setting->display_name)" required />
            <x-input-error class="mt-2" :messages="$errors->get('school_name')" />
        </div>

        <div>
            <x-input-label for="school_address" value="Alamat" />
            <textarea id="school_address" name="school_address" class="form-input" rows="3">{{ old('school_address', $setting->school_address) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('school_address')" />
        </div>

        <div class="border-t border-slate-200 pt-4">
            <x-input-label for="school_logo" value="Logo sekolah" />
            <div class="flex flex-wrap items-center gap-4">
                <div class="grid size-16 shrink-0 place-items-center rounded-xl bg-primary-50">
                    <x-school-mark :settings="$setting" alt="Logo saat ini" />
                </div>
                <div class="min-w-0 flex-1">
                    <input id="school_logo" name="school_logo" type="file"
                        class="block w-full text-sm text-slate-600 file:rounded-lg file:border-0 file:bg-primary-50 file:px-3 file:py-3 file:font-semibold file:text-primary-700 hover:file:bg-primary-100"
                        accept="image/*" aria-describedby="school-logo-help">
                    <p id="school-logo-help" class="mt-2 text-xs text-slate-600">Maksimal 2 MB. Biarkan kosong untuk mempertahankan logo saat ini.</p>
                </div>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('school_logo')" />
        </div>

        <x-primary-button>Simpan perubahan</x-primary-button>
    </form>
</x-app-layout>
