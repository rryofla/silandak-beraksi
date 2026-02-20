<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsetBisaDijual extends Model
{
    use HasFactory;

    protected $table = 'aset_bisa_dijual';

    protected $fillable = [
        'value',
    ];
}