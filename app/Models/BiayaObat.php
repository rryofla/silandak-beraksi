<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiayaObat extends Model
{
    use HasFactory;

    protected $table = 'biaya_obat';

    protected $fillable = [
        'value',
    ];
}