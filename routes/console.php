<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

// Pemulihan akun bila kata sandi admin terlupa.
Artisan::command('admin:sandi {email}', function (string $email) {
    $sandi = $this->secret('Kata sandi baru (minimal 10 karakter)');
    if (mb_strlen((string) $sandi) < 10) {
        $this->error('Kata sandi terlalu pendek.');

        return 1;
    }
    $user = User::firstOrNew(['email' => $email]);
    $user->name ??= 'Administrator';
    $user->password = $sandi;
    $user->save();
    $this->info('Kata sandi admin '.$email.' sudah disimpan.');
})->purpose('Buat admin atau atur ulang kata sandinya');
