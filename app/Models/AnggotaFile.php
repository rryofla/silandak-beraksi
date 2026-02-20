<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnggotaFile extends Model
{
    protected $table = 'anggota_file';
    protected $fillable = ['anggota_id', 'filename', 'keterangan','is_foto'];
    
    public $timestamps = false;

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }
}
