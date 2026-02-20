<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanKematian extends Model
{
    use HasFactory;

    // --- TAMBAHKAN BARIS INI ---
    // Agar Laravel membaca tabel 'laporan_kematian' (tanpa 's')
    protected $table = 'laporan_kematian';
    
    protected $guarded = [];

    // Relasi ke Desa
    public function desa() {
        return $this->belongsTo(Desa::class);
    }

    // Relasi ke Kecamatan
    public function kecamatan() {
        return $this->belongsTo(Kecamatan::class);
    }

    // Relasi ke User Pelapor
    public function user() {
        return $this->belongsTo(User::class);
    }
} 