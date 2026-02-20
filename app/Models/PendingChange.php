<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendingChange extends Model
{
    protected $table = 'pending_changes';
    protected $fillable = [
        'model_type',
        'model_id',
        'action',
        'field_name',
        'old_value',
        'new_value',
        'status',
        'submitted_at',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function model()
    {
        return $this->morphTo();
    }

    public static function getHistory($modelType, $modelId = null)
    {
        $query = self::where('model_type', $modelType);
        if ($modelId) {
            $query->where('model_id', $modelId);
        }
        return $query->get();
    }

   
}
