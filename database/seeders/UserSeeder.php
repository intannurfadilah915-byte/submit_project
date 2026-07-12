<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Contoh Guru
        User::create([
            'name' => 'Fikri, S.Kom.',
            'email' => 'guru@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'Guru',
        ]);

        // 2. Akun Contoh Siswa
        User::create([
            'name' => 'Budi Setiawan',
            'email' => 'siswa@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'Siswa',
        ]);
    }
}