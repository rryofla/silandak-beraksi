<?php

namespace App\Traits;

use App\Models\PendingChange;

trait HasPendingChanges
{
    public static function bootHasPendingChanges()
    {
        // Remove creating event, use created instead
        static::created(function ($model) {
            try {
                PendingChange::create([
                    'model_type' => get_class($model),
                    'model_id' => $model->id, // Now we have the ID
                    'action' => 'create',
                    'status' => 'pending',
                    'submitted_at' => now(),
                ]);
            } catch (\Exception $e) {
                \Log::error('Error creating pending change: ' . $e->getMessage());
            }
        });

        static::updating(function ($model) {
    $dirty = $model->getDirty();
    //jika model approved = 0 maka tidak di simpan ke pending changes langsung di update
    if($model->approve == 0){
        return true;
    }

    foreach ($dirty as $field => $newValue) {
        // Check existing pending change
        $existingPendingChange = PendingChange::where([
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'field_name' => $field,
            'status' => 'pending'
        ])->first();

        if ($existingPendingChange) {
            // Update existing pending change
            $existingPendingChange->update([
                'new_value' => $newValue,
                'submitted_at' => now(),
            ]);
        } else {
            // Create new pending change
            PendingChange::create([
                'model_type' => get_class($model),
                'model_id' => $model->id,
                'action' => 'update', 
                'field_name' => $field,
                'old_value' => $model->getOriginal($field),
                'new_value' => $newValue,
                'status' => 'pending',
                'submitted_at' => now(),
            ]);
        }
    }
    return false;
});

        static::deleting(function ($model) {
            PendingChange::create([
                'model_type' => get_class($model),
                'model_id' => $model->id,
                'action' => 'delete',
                'status' => 'pending',
                'submitted_at' => now(),
            ]);
            return false;
        });
    }
}