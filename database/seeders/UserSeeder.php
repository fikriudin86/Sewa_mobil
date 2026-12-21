<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@sewamobil.test',
        ]);

        $admin->name = 'Admin Bandung';
        $admin->phone = '081234567890';
        $admin->password = Hash::make('Admin12345');
        $admin->role = 'admin';
        $admin->save();

        $customer = User::firstOrNew([
            'email' => 'andi.pratama@example.com',
        ]);

        $customer->name = 'Andi Pratama';
        $customer->phone = '081234567891';
        $customer->password = Hash::make('Andi12345');
        $customer->role = 'customer';
        $customer->save();
    }
}