<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Jangan menggunakan kredensial bawaan atau mereset akun lama.
        // Admin lokal dibuat dengan php artisan app:admin-account <email>.
        // Pelanggan mendaftar lewat UI.
        $this->command?->info('Seeder akun dilewati. Gunakan app:admin-account untuk admin lokal.');
    }
}
