<?php

namespace Database\Seeders;

use App\Models\Beasiswa;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Beasiswa::insert([
            [
                "nama" => "SMART Technologies Scholarship",
                "gelar" => "S1",
                "tersedia" => true,
            ],
            [
                "nama" => "Mahasiswa Luar Biasa",
                "gelar" => "S1",
                "tersedia" => true,
            ],
            [
                "nama" => "Beasiswa Bantuan Biaya Pendidikan",
                "gelar" => "S1",
                "tersedia" => true,
            ],
            [
                "nama" => "Eco Forward Scholarship",
                "gelar" => "S1",
                "tersedia" => true,
            ],
            [
                "nama" => "Beasiswa Garuda Warna",
                "gelar" => "S1",
                "tersedia" => true,
            ],
        ]);
    }
}
