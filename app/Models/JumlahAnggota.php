<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JumlahAnggota extends Model
{
    use HasFactory;

    protected $table = 'jumlah_anggota';

    protected $fillable = [
        'value',
    ];
}