<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'name', 'industry', 'address', 'address_line2', 'postcode', 'city', 'district', 'state',
        'contact_person', 'contact_email', 'contact_phone',
    ];

    /**
     * Alamat penuh berformat standard Malaysia:
     * "Alamat 1, Alamat 2, 43000 Kajang, Negeri".
     */
    public function getFullAddressAttribute(): string
    {
        $cityLine = trim(($this->postcode ? $this->postcode.' ' : '').$this->city);

        return implode(', ', array_filter([$this->address, $this->address_line2, $cityLine, $this->state]));
    }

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
