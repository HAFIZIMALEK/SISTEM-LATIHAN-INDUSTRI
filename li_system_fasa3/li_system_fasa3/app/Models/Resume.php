<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

/** Resume pelajar: profil + jadual maklumat (contact, education, experience, skills, languages, references, projects) + sijil disulitkan */
class Resume extends Model
{
    protected $fillable = ['student_id', 'headline', 'about', 'photo_path'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function contact(): HasOne
    {
        return $this->hasOne(ResumeContact::class);
    }

    public function educations(): HasMany
    {
        return $this->hasMany(ResumeEducation::class)->orderBy('sort_order');
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(ResumeExperience::class)->orderBy('sort_order');
    }

    public function skills(): HasMany
    {
        return $this->hasMany(ResumeSkill::class)->orderBy('sort_order');
    }

    public function languages(): HasMany
    {
        return $this->hasMany(ResumeLanguage::class)->orderBy('sort_order');
    }

    public function references(): HasMany
    {
        return $this->hasMany(ResumeReference::class)->orderBy('sort_order');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(ResumeProject::class)->orderBy('sort_order');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(ResumeCertificate::class)->orderBy('id');
    }

    /** Muat semua relasi yang diperlukan untuk paparan / PDF */
    public function loadAll(): static
    {
        return $this->load(['student.user', 'contact', 'educations', 'experiences', 'skills', 'languages', 'references', 'projects', 'certificates']);
    }

    public function hasPhoto(): bool
    {
        return $this->photo_path && Storage::disk('public')->exists($this->photo_path);
    }

    /** Gambar sebagai data-URI supaya sama untuk paparan web & PDF (tak perlu storage:link) */
    public function photoDataUri(): ?string
    {
        if (! $this->hasPhoto()) {
            return null;
        }

        return 'data:image/jpeg;base64,'.base64_encode(Storage::disk('public')->get($this->photo_path));
    }
}
