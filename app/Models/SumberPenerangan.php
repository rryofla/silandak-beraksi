<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SumberPenerangan extends Model
{
    use HasFactory;

    protected $table = 'sumber_penerangan';

    protected $fillable = [
        'value',
    ];
}