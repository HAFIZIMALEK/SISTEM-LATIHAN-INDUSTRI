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

    protected $fillable = ['name', 'email', 'phone', 'bio', 'avatar_path', 'role', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'announcements_seen_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Pengumuman yang masih dibuka dan diterbitkan selepas kali terakhir pengguna membuka halaman Pengumuman */
    public function newAnnouncementsCount(): int
    {
        return Announcement::open()
            ->when($this->announcements_seen_at, fn ($q, $seen) => $q->where('created_at', '>', $seen))
            ->count();
    }

    /** URL gambar profil (disajikan melalui route berpengesahan); null jika tiada */
    public function avatarUrl(): ?string
    {
        return $this->avatar_path
            ? route('profile.avatar', ['user' => $this->id, 'v' => substr(md5($this->avatar_path), 0, 8)])
            : null;
    }

    public function announcements(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    /** Permohonan yang dipilih koordinator ini */
    public function coordinatedPlacements(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Placement::class, 'coordinator_id');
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
