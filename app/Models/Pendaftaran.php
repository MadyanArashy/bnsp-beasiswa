<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $fillable = [
        "nama",
        "email",
        "nomor_hp",
        "semester",
        "ipk",
        "file_path",
        "beasiswa_id",
        "verifikasi"
    ];

    public function beasiswa() {
        return $this->belongsTo(Beasiswa::class, 'beasiswa_id');
    }
}
