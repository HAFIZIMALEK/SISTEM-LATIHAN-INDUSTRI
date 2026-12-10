<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'role', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::Admin->value;
    }

    public function isCoordinator(): bool
    {
        return $this->role === Role::Coordinator->value;
    }

    public function isStudent(): bool
    {
        return $this->role === Role::Student->value;
    }

    /** Admin atau koordinator: boleh semak permohonan, logbook dan resume pelajar */
    public function isStaff(): bool
    {
        return in_array($this->role, Role::staff(), true);
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function roleLabel(): string
    {
        return Role::tryFrom((string) $this->role)?->label() ?? ucfirst((string) $this->role);
    }

    /** Program yang diselia oleh koordinator ini */
    public function programmes(): BelongsToMany
    {
        return $this->belongsToMany(Programme::class, 'coordinator_programme');
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }
}
