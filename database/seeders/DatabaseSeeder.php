<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Hapus data lama agar bersih dengan menonaktifkan foreign key checks sementara
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        User::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // 1. Akun Pak RT (Admin)
        User::create([
            'name' => 'Pak RT Makmur',
            'nik' => '3201010101010001',
            'phone' => '081234567890',
            'email' => 'pakrt@sira.id',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'rt'
        ]);

        // 2. Akun Warga Biasa
        User::create([
            'name' => 'Warga Sejahtera',
            'nik' => '3201010101010002',
            'phone' => '089876543210',
            'email' => 'warga@sira.id',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'user'
        ]);
    }
}
