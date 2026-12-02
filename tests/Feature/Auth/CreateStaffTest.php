<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('creates a staff account with a hashed password', function () {
    $this->artisan('library:create-staff')
        ->expectsQuestion('Nama petugas', 'Petugas Mudita')
        ->expectsQuestion('Alamat email', 'petugas@example.test')
        ->expectsQuestion('Kata sandi, minimal 12 karakter', 'kata-sandi-uji-kuat')
        ->expectsQuestion('Ulangi kata sandi', 'kata-sandi-uji-kuat')
        ->assertSuccessful();

    $user = User::where('email', 'petugas@example.test')->firstOrFail();
    expect(Hash::check('kata-sandi-uji-kuat', $user->password))->toBeTrue();
});

it('rejects mismatched passwords', function () {
    $this->artisan('library:create-staff')
        ->expectsQuestion('Nama petugas', 'Petugas Mudita')
        ->expectsQuestion('Alamat email', 'petugas@example.test')
        ->expectsQuestion('Kata sandi, minimal 12 karakter', 'kata-sandi-uji-kuat')
        ->expectsQuestion('Ulangi kata sandi', 'kata-sandi-yang-berbeda')
        ->expectsOutput('Konfirmasi kata sandi berbeda.')
        ->assertFailed();

    $this->assertDatabaseMissing('users', ['email' => 'petugas@example.test']);
});
