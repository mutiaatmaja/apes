<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Murid;
use App\Models\Kategori;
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
        // User::factory(10)->create();

        User::create([
            'name' => 'Pak Maja',
            'email' => 'pakmaja@sekolah.com',
            'password' => bcrypt('1234567890'),
        ]);

        Kategori::create(['nama_kategori' => 'Fasilitas Sekolah']);
        Kategori::create(['nama_kategori' => 'Kegiatan Ekstrakurikuler']);
        Kategori::create(['nama_kategori' => 'Kebersihan dan Keamanan']);
        Kategori::create(['nama_kategori' => 'Lain-lain']);

        Murid::create([
            'nisn' => '0012345678',
            'nama_murid' => 'Andi Saputra',
            'kelas' => 'X'
        ]);

        Murid::create([
            'nisn' => '8658524569',
            'nama_murid' => 'Budi Santoso',
            'kelas' => 'XI'
        ]);
        Murid::create([
            'nisn' => '6317835420',
            'nama_murid' => 'Citra Lestari',
            'kelas' => 'XII'
        ]);
        
    }
}
