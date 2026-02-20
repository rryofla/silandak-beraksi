<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeluargaFile extends Model
{
    use HasFactory;
    //nama tabel keluarga_file
    protected $table = 'keluarga_file';


    protected $fillable = [
        'keluarga_id',
        'user_id',
        'path',
        'keterangan',
        'jenis',

    ];

    public function Keluarga()
    {
        return $this->belongsTo(Keluarga::class);
    }
}
