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
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string("nama");
            $table->string("email");
            $table->string("nomor_hp");
            $table->tinyInteger("semester");
            $table->decimal("ipk", 3, 2);
            $table->string('file_path');
            $table->foreignId("beasiswa_id")->constrained("beasiswas");
            $table->boolean("verifikasi")->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
