<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    use HasFactory;

    protected $table = 'kecamatans';

    protected $fillable = [
        'kode_kecamatan',
        'nama_kecamatan',
        'kode_kab',
    ];

    public function desa()
    {
        return $this->hasMany(Desa::class, 'kecamatan_id');
    }

    public function keluarga()
    {
        return $this->hasMany(Keluarga::class, 'kecamatan_id');
    }
}