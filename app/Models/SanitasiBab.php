<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SanitasiBab extends Model
{
    use HasFactory;

    protected $table = 'sanitasi_bab';

    protected $fillable = [
        'value',
    ];
}