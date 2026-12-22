<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class AdminAccount extends Command
{
    protected $signature = 'app:admin-account {email : Email administrator}';
    protected $description = 'Buat admin lokal atau ganti password admin yang sudah ada secara interaktif';

    public function handle(): int
    {
        if (!app()->environment('local')) {
            $this->error('Perintah ini hanya tersedia pada lingkungan local.');
            return self::FAILURE;
        }

        $email = trim((string) $this->argument('email'));
        if (strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email tidak valid.');
            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();
        if ($user && $user->role !== 'admin') {
            $this->error('Email sudah digunakan pelanggan. Akun tidak diubah.');
            return self::FAILURE;
        }
        if ($user && !$this->confirm('Ganti password administrator ini?')) {
            return self::SUCCESS;
        }

        $password = $this->secret('Password baru (minimal 12 karakter, maksimal 72 byte)', false);
        $repeat = $this->secret('Ulangi password', false);
        if (!is_string($password) || mb_strlen($password) < 12
            || strlen($password) > 72 || $password !== $repeat) {
            $this->error('Password tidak memenuhi syarat atau tidak cocok.');
            return self::FAILURE;
        }

        if (!$user) {
            $user = new User();
            $user->email = $email;
            $user->name = 'Administrator';
            $user->role = 'admin';
        }
        $user->password = Hash::make($password);
        $user->setRememberToken(null);
        $user->save();

        // Invalidate database sessions only when using that session driver.
        if (config('session.driver') === 'database') {
            \Illuminate\Support\Facades\DB::connection(config('session.connection'))
                ->table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }

        $this->info('Akun admin berhasil disimpan. Silakan login dengan password baru.');
        return self::SUCCESS;
    }
}
