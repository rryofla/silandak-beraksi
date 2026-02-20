<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeluargaHistory extends Model
{
    use HasFactory;

    protected $table = 'keluarga_histori';

    protected $fillable = [
        'keluarga_id',
        'column_name',
        'old_value',
        'new_value',
        'user_id',
        'status'
    ];

    public function keluarga()
    {
        return $this->belongsTo(Keluarga::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}