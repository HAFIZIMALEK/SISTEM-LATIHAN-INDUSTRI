<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'name', 'industry', 'address', 'city', 'state',
        'contact_person', 'contact_email', 'contact_phone',
    ];

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }
}
