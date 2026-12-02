<x-guest-layout>
    <h1 class="guest-title mb-3">Konfirmasi kata sandi</h1>
    <div class="mb-4 text-sm text-gray-600">
        Masukkan kata sandi akun petugas untuk melanjutkan.
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Kata sandi" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button>
                Konfirmasi kata sandi
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
