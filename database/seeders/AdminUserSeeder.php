<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Admin (Khusus Admin, tidak ada registrasi mandiri, dibuat via Seeder)
        User::updateOrCreate(
            ['email' => 'admin@silab.com'],
            [
                'name' => 'Admin SiLab',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // 2. Akun Mahasiswa / Peminjam contoh
        User::updateOrCreate(
            ['email' => 'user@silab.com'],
            [
                'name' => 'Mahasiswa Peminjam',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'role' => 'peminjam',
                'email_verified_at' => now(),
            ]
        );

        // Pastikan semua user yang bukan admin memiliki role 'peminjam'
        User::where('role', '!=', 'admin')->orWhereNull('role')->update([
            'role' => 'peminjam',
        ]);
        
        // Pastikan admin tetap admin
        User::where('email', 'admin@silab.com')->update([
            'role' => 'admin',
            'is_admin' => true,
        ]);
    }
}
