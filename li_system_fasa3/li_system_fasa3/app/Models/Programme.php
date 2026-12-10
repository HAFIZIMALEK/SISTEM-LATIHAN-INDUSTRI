<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Programme extends Model
{
    protected $fillable = ['code', 'name'];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function coordinators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'coordinator_programme');
    }

    /** Contoh: "CS110 - Diploma in Information Management" */
    public function getLabelAttribute(): string
    {
        return $this->code.' - '.$this->name;
    }
}
