<x-guest-layout>
    <h1 class="guest-title mb-3">Verifikasi email</h1>
    <div class="mb-4 text-sm text-gray-600">
        Buka tautan verifikasi yang dikirim ke email Anda. Jika email belum diterima, kirim ulang tautannya.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-700" role="status">
            Tautan verifikasi baru sudah dikirim.
        </div>
    @endif

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    Kirim ulang tautan
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
