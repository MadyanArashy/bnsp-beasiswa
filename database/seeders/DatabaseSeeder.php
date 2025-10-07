<?php

namespace Database\Seeders;

use App\Models\Beasiswa;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $now = Carbon::now();

        Beasiswa::insert([
            [
                "nama" => "Bantuan Biaya Pendidikan SMA",
                "gelar" => "SMA/K",
                "tipe" => "Akademik",
                "tersedia" => true,
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "nama" => "Beasiswa Siswa Menengah Jenius",
                "gelar" => "SMA/K",
                "tipe" => "Akademik",
                "tersedia" => true,
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "nama" => "Beasiswa Atlet SMAN 1 Bogor",
                "gelar" => "SMA/K",
                "tipe" => "Non-Akademik",
                "tersedia" => true,
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "nama" => "SMART Technologies Scholarship",
                "gelar" => "S1",
                "tipe" => "Akademik",
                "tersedia" => true,
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "nama" => "Beasiswa Mahasiswa Luar Biasa",
                "gelar" => "S1",
                "tipe" => "Akademik",
                "tersedia" => true,
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "nama" => "Beasiswa Bantuan Biaya Pendidikan",
                "gelar" => "S1",
                "tipe" => "Akademik",
                "tersedia" => true,
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "nama" => "Beasiswa Relawan Indonesia",
                "gelar" => "S1",
                "tipe" => "Non-Akademik",
                "tersedia" => true,
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "nama" => "Beasiswa Garuda Warna",
                "gelar" => "S1",
                "tipe" => "Non-Akademik",
                "tersedia" => true,
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "nama" => "Beasiswa Seni dan Budaya Indonesia",
                "gelar" => "S1",
                "tipe" => "Non-Akademik",
                "tersedia" => true,
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "nama" => "SEARS Collegiate Athletic Scholarship",
                "gelar" => "S1",
                "tipe" => "Non-Akademik",
                "tersedia" => true,
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "nama" => "DAAD Master of Applied Sciences Scholarship",
                "gelar" => "S2",
                "tipe" => "Akademik",
                "tersedia" => true,
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "nama" => "DAAD Indonesia Master's Degree Scholarship",
                "gelar" => "S2",
                "tipe" => "Akademik",
                "tersedia" => true,
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "nama" => "Fullbright Master's Degree Scholarship",
                "gelar" => "S2",
                "tipe" => "Akademik",
                "tersedia" => true,
                "created_at" => $now,
                "updated_at" => $now,
            ],
        ]);
    }
}
