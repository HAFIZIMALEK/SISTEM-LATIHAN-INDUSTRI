<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\URL;

/** SV syarikat dengan akses portal. Tiada akaun/kata laluan: masuk melalui pautan bertandatangan (signed URL). */
class CompanySupervisor extends Model
{
    use SoftDeletes;

    /** Akses dan paparan pelajar kekal sehingga sekian hari selepas tamat LI */
    public const GRACE_DAYS = 30;

    protected $fillable = ['company_id', 'name', 'email', 'link_version', 'expires_at', 'last_access_at'];

    protected $attributes = ['link_version' => 1];

    protected $casts = ['link_version' => 'integer', 'expires_at' => 'datetime', 'last_access_at' => 'datetime'];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
    }

    /** Pelajar yang boleh dilihat: penempatan diluluskan di syarikat SV ini sahaja, dan belum lama tamat */
    public function placements(): Builder
    {
        return Placement::query()
            ->where('company_id', $this->company_id)
            ->where('status', 'approved')
            ->whereDate('end_date', '>=', today()->subDays(self::GRACE_DAYS));
    }

    public function isActive(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isFuture();
    }

    /** Aktifkan / lanjutkan akses sehingga 30 hari selepas LI terakhir di syarikat ini tamat */
    public function grant(): void
    {
        $lastEnd = $this->placements()->max('end_date');
        $from = $lastEnd ? \Illuminate\Support\Carbon::parse($lastEnd)->max(today()) : today();

        $this->expires_at = $from->copy()->addDays(self::GRACE_DAYS)->endOfDay();
        $this->save();
    }

    /** Batalkan akses: pautan lama dan sesi yang sedang dibuka terus tidak sah */
    public function revoke(): void
    {
        $this->update(['expires_at' => null, 'link_version' => $this->link_version + 1]);
    }

    /** Buang daripada senarai. Jika pernah ditemu bual, baris disembunyikan sahaja supaya rekod temu bual kekal. */
    public function remove(): void
    {
        $this->revoke();
        $this->interviews()->exists() ? $this->delete() : $this->forceDelete();
    }

    public function link(): string
    {
        return URL::temporarySignedRoute('sv.enter', $this->expires_at, [
            'supervisor' => $this->id,
            'version' => $this->link_version,
        ]);
    }
}
