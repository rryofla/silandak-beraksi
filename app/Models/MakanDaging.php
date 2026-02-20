<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MakanDaging extends Model
{
    use HasFactory;

    protected $table = 'makan_daging';

    protected $fillable = [
        'value',
    ];
}