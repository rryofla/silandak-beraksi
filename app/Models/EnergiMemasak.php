<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnergiMemasak extends Model
{
    use HasFactory;

    protected $table = 'energi_memasak';

    protected $fillable = [
        'value',
    ];
}