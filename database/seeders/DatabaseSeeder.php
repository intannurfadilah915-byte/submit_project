<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Hapus data user lama agar tidak duplikat saat seeder dijalankan
        User::truncate();

        // 1. Buat Akun Guru
        User::create([
            'name' => 'guru',
            'email' => 'guru@gmail.com', // Tetap diisi formalitas kolom database jika ada
            'password' => Hash::make('12345'),
        ]);

        // 2. Buat Akun Siswa (Budi)
        User::create([
            'name' => 'budi',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('12345'),
        ]);
    }
}