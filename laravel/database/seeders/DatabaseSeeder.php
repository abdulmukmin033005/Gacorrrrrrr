<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Password user factory: "password"
        $adha = User::factory()->create([
            'name' => 'Adha Muddin',
            'email' => 'test@example.com',
        ]);

        $abdul = User::factory()->create([
            'name' => 'Abdul Mukmin',
            'email' => 'abdul@example.com',
        ]);

        User::factory()->create([
            'name' => 'Nazril',
            'email' => 'nazril@example.com',
        ]);

        Item::create([
            'user_id' => $adha->id,
            'nama' => 'Sepeda Gunung',
            'deskripsi' => 'Sepeda bekas, kondisi baik, ukuran 26 inci.',
            'barang_dicari' => 'Laptop bekas',
        ]);

        Item::create([
            'user_id' => $adha->id,
            'nama' => 'Buku Pemrograman Web',
            'deskripsi' => 'Kumpulan 5 buku PHP dan Laravel.',
            'barang_dicari' => 'Headset',
        ]);

        Item::create([
            'user_id' => $abdul->id,
            'nama' => 'Kamera Mirrorless',
            'deskripsi' => 'Kamera bekas lengkap dengan lensa kit.',
            'barang_dicari' => 'Smartphone',
        ]);

        Program::create([
            'nama' => 'Program Lingkungan',
            'deskripsi' => 'Kegiatan bersih-bersih lingkungan sekitar.',
        ]);
    }
}
