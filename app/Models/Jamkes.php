<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jamkes extends Model
{
    use HasFactory;

    protected $table = 'jamkes';
    protected $fillable = [
        'value'
    ];
}
