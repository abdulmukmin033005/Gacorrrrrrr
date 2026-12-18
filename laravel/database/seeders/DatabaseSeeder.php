<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Akun admin bawaan (password: "password")
        User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Barterin',
                'phone' => '081100001111',
                'role' => 'admin',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        // Akun anggota contoh (password: "password")
        User::query()->updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Adha Muddin',
                'phone' => '081234567890',
                'role' => 'member',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'abdul@example.com'],
            [
                'name' => 'Abdul Mukmin',
                'phone' => '081298765432',
                'role' => 'member',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'nazril@example.com'],
            [
                'name' => 'Nazril',
                'phone' => '085612345678',
                'role' => 'member',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );
    }
}
