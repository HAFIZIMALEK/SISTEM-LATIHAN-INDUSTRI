<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Logbook extends Model
{
    protected $fillable = [
        'placement_id', 'week_no', 'week_start', 'week_end',
        'activities', 'learning_outcome', 'status', 'comment',
    ];

    protected $casts = [
        'week_start' => 'date',
        'week_end' => 'date',
    ];

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }
}
