<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('beasiswas', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string("nama");
            $table->enum('gelar', [
                'SMA/K',
                'D1',
                'D2',
                'D3',
                'D4',
                'S1',
                'S2',
                'S3',
                'Profesi',
                'Sp-1',
                'Sp-2',
                'Sertifikasi'
            ]);
            $table->enum('tipe', ["Akademik", "Non-Akademik"]);
            $table->boolean("tersedia");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beasiswas');
    }
};
