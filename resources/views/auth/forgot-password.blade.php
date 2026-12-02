<x-guest-layout>
    <div class="mb-6">
        <h1 class="guest-title">Lupa kata sandi</h1>
        <p class="mt-2 text-sm text-slate-600">Masukkan alamat email akun petugas. Kami akan mengirim tautan untuk mengatur ulang kata sandi.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                Kirim tautan
            </x-primary-button>
        </div>
    </form>

    <a href="{{ route('login') }}" class="guest-link mt-5 inline-flex text-sm">Kembali ke halaman masuk</a>
</x-guest-layout>
