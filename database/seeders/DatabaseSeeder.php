<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(KontenAwalSeeder::class);

        if (User::count() === 0) {
            $email = config('admin.email');
            $password = config('admin.password') ?: Str::password(14, symbols: false);
            User::create(['name' => 'Administrator', 'email' => $email, 'password' => $password]);

            $this->command?->newLine();
            $this->command?->info('=== AKUN ADMIN (catat sekarang) ===');
            $this->command?->info('Email      : '.$email);
            $this->command?->info('Kata sandi : '.$password);
        }
    }
}
