<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiayaSekolah extends Model
{
    use HasFactory;

    protected $table = 'biaya_sekolah';

    protected $fillable = [
        'value',
    ];
}