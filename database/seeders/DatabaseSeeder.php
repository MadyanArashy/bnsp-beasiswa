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
                "nama" => "Bantuan Biaya Pendidikan SMA",
                "gelar" => "SMA/K",
                "tipe" => "Akademik",
                "tersedia" => true,
            ],
            [
                "nama" => "Beasiswa Siswa Menengah Jenius",
                "gelar" => "SMA/K",
                "tipe" => "Akademik",
                "tersedia" => true,
            ],
            [
                "nama" => "Beasiswa Atlet SMAN 1 Bogor",
                "gelar" => "SMA/K",
                "tipe" => "Non-Akademik",
                "tersedia" => true,
            ],
            [
                "nama" => "SMART Technologies Scholarship",
                "gelar" => "S1",
                "tipe" => "Akademik",
                "tersedia" => true,
            ],
            [
                "nama" => "Beasiswa Mahasiswa Luar Biasa",
                "gelar" => "S1",
                "tipe" => "Akademik",
                "tersedia" => true,
            ],
            [
                "nama" => "Beasiswa Bantuan Biaya Pendidikan",
                "gelar" => "S1",
                "tipe" => "Akademik",
                "tersedia" => true,
            ],
            [
                "nama" => "Beasiswa Relawan Indonesia",
                "gelar" => "S1",
                "tipe" => "Non-Akademik",
                "tersedia" => true,
            ],
            [
                "nama" => "Beasiswa Garuda Warna",
                "gelar" => "S1",
                "tipe" => "Non-Akademik",
                "tersedia" => true,
            ],
            [
                "nama" => "Beasiswa Seni dan Budaya Indonesia",
                "gelar" => "S1",
                "tipe" => "Non-Akademik",
                "tersedia" => true,
            ],
            [
                "nama" => "SEARS Collegiate Athletic Scholarship",
                "gelar" => "S1",
                "tipe" => "Non-Akademik",
                "tersedia" => true,
            ],
            [
                "nama" => "DAAD Master of Applied Sciences Scholarship",
                "gelar" => "S2",
                "tipe" => "Akademik",
                "tersedia" => true,
            ],
            [
                "nama" => "DAAD Indonesia Master's Degree Scholarship",
                "gelar" => "S2",
                "tipe" => "Akademik",
                "tersedia" => true,
            ],
            [
                "nama" => "Fullbright Master's Degree Scholarship",
                "gelar" => "S2",
                "tipe" => "Akademik",
                "tersedia" => true,
            ],
        ]);
    }
}
