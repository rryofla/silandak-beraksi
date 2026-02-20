<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KepemilikanIdentitas extends Model
{
    use HasFactory;

    protected $table = 'kepemilikan_identitas';
    protected $fillable = [
        'value'
    ];
}
