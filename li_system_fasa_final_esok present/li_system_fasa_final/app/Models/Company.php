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

    public function messages(): HasMany
    {
        return $this->hasMany(CompanyMessage::class);
    }

    /** SV yang diberi akses portal */
    public function supervisors(): HasMany
    {
        return $this->hasMany(CompanySupervisor::class);
    }

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }
}
