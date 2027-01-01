<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Semester extends Model
{
    protected $fillable = ['name', 'start_date', 'end_date', 'is_active'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getTotalWeeksAttribute(): int
    {
        return (int) ceil(($this->start_date->diffInDays($this->end_date) + 1) / 7);
    }

    /** Contoh: "Mac - Ogos 2027 (01/03/2027 - 13/08/2027)" */
    public function getLabelAttribute(): string
    {
        return $this->name.' ('.$this->start_date->format('d/m/Y').' - '.$this->end_date->format('d/m/Y').')';
    }
}
