<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('creates a staff account with a hashed six-character password', function () {
    $this->artisan('library:create-staff')
        ->expectsQuestion('Nama petugas', 'Petugas Mudita')
        ->expectsQuestion('Alamat email', 'petugas@example.test')
        ->expectsQuestion('Kata sandi, minimal 6 karakter', 'uji123')
        ->expectsQuestion('Ulangi kata sandi', 'uji123')
        ->assertSuccessful();

    $user = User::where('email', 'petugas@example.test')->firstOrFail();
    expect(Hash::check('uji123', $user->password))->toBeTrue();
});

it('rejects passwords shorter than six characters', function () {
    $this->artisan('library:create-staff')
        ->expectsQuestion('Nama petugas', 'Petugas Mudita')
        ->expectsQuestion('Alamat email', 'petugas@example.test')
        ->expectsQuestion('Kata sandi, minimal 6 karakter', 'uji12')
        ->expectsQuestion('Ulangi kata sandi', 'uji12')
        ->expectsOutput('Kata sandi minimal 6 karakter.')
        ->assertFailed();

    $this->assertDatabaseMissing('users', ['email' => 'petugas@example.test']);
});

it('rejects mismatched passwords', function () {
    $this->artisan('library:create-staff')
        ->expectsQuestion('Nama petugas', 'Petugas Mudita')
        ->expectsQuestion('Alamat email', 'petugas@example.test')
        ->expectsQuestion('Kata sandi, minimal 6 karakter', 'kata-sandi-uji-kuat')
        ->expectsQuestion('Ulangi kata sandi', 'kata-sandi-yang-berbeda')
        ->expectsOutput('Konfirmasi kata sandi berbeda.')
        ->assertFailed();

    $this->assertDatabaseMissing('users', ['email' => 'petugas@example.test']);
});
