<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Sijil pelajar. Kandungan fail disulitkan dengan Crypt (APP_KEY) dan disimpan pada disk 'local'
 * (persendirian, tidak boleh diakses melalui URL). Hanya boleh dimuat turun melalui route berpolisi.
 */
class ResumeCertificate extends Model
{
    public const MAX_PER_RESUME = 5;

    public const ALLOWED_MIMES = ['application/pdf', 'image/jpeg', 'image/png'];

    public const DISK = 'local';

    protected $table = 'resume_certificates';

    protected $fillable = ['resume_id', 'title', 'issuer', 'issued_year', 'path', 'original_name', 'mime', 'size'];

    protected static function booted(): void
    {
        // Buang fail disulitkan apabila rekod dipadam melalui Eloquent
        static::deleting(function (ResumeCertificate $certificate) {
            Storage::disk(self::DISK)->delete($certificate->path);
        });
    }

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }

    /** Sulitkan dan simpan kandungan; pulangkan path relatif */
    public static function storeEncrypted(string $contents): string
    {
        $path = 'certificates/'.Str::uuid().'.enc';
        Storage::disk(self::DISK)->put($path, Crypt::encryptString($contents));

        return $path;
    }

    /** Nyahsulit kandungan; null jika fail hilang atau tidak boleh dinyahsulit (cth APP_KEY berubah) */
    public function decryptedContents(): ?string
    {
        $disk = Storage::disk(self::DISK);

        if (! $disk->exists($this->path)) {
            return null;
        }

        try {
            return Crypt::decryptString($disk->get($this->path));
        } catch (DecryptException) {
            return null;
        }
    }
}
