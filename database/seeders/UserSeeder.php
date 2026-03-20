<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@apotek.com',
            'role' => 'superadmin',
            'password' => Hash::make('apotek123'),
        ]);

        // 2. Akun Admin
        User::create([
            'name' => 'Admin Toko',
            'email' => 'admin@apotek.com',
            'role' => 'admin',
            'password' => Hash::make('apotek123'),
        ]);

        // 3. Akun Kasir
        User::create([
            'name' => 'Kasir Utama',
            'email' => 'kasir@apotek.com',
            'role' => 'kasir',
            'password' => Hash::make('apotek123'),
        ]);
    }
}