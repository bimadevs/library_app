<x-guest-layout variant="login">
    <div class="mb-7">
        <h1 class="guest-title">Masuk sebagai petugas</h1>
        <p class="mt-2 text-sm text-slate-600">Gunakan email dan kata sandi akun perpustakaan.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="form-label">Alamat email</label>
            <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}"
                required autocomplete="username" @error('email') aria-invalid="true" aria-describedby="login-email-error" @enderror>
            <x-input-error id="login-email-error" :messages="$errors->get('email')" class="mt-2" role="alert" />
        </div>

        <div>
            <label for="password" class="form-label">Kata sandi</label>
            <input id="password" class="form-input" type="password" name="password"
                required autocomplete="current-password" @error('password') aria-invalid="true" aria-describedby="login-password-error" @enderror>
            <x-input-error id="login-password-error" :messages="$errors->get('password')" class="mt-2" role="alert" />
        </div>

        <label for="remember_me" class="inline-flex min-h-11 cursor-pointer items-center gap-2 text-sm text-slate-700">
            <input id="remember_me" type="checkbox" class="rounded border-[#7e8f83] text-primary-700 focus:ring-primary-600" name="remember">
            Ingat saya
        </label>

        <button type="submit" class="btn btn-primary login-submit w-full">
            Masuk <x-workspace-icon name="arrow" />
        </button>
    </form>
</x-guest-layout>
