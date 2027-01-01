<?php

namespace App\Support;

use App\Models\Resume;

/**
 * Kemajuan resume untuk meter dan syarat butang permohonan.
 * Setiap bahagian wajib bernilai sama. Ubah MIN untuk melaraskan bilangan minimum rekod.
 */
class ResumeProgress
{
    /** Bilangan minimum rekod bagi bahagian berjadual */
    public const MIN = ['educations' => 1, 'skills' => 1, 'projects' => 1];

    /** @return array{percent:int, complete:bool, items:array<int,array{key:string,label:string,done:bool}>} */
    public static function for(?Resume $resume): array
    {
        $resume = $resume?->exists ? $resume : null;

        $count = function (string $relation) use ($resume): int {
            if (! $resume) {
                return 0;
            }

            return $resume->relationLoaded($relation) ? $resume->{$relation}->count() : $resume->{$relation}()->count();
        };

        $contact = $resume?->contact;

        $items = [
            ['key' => 'profile', 'label' => 'Profil (tajuk resume dan About Me)',
                'done' => $resume && filled(trim((string) $resume->headline)) && filled(trim((string) $resume->about))],
            ['key' => 'contact', 'label' => 'Maklumat hubungan (telefon, emel, alamat)',
                'done' => $contact && filled($contact->phone) && filled($contact->email) && filled($contact->address)],
            ['key' => 'educations', 'label' => 'Kelayakan / pendidikan (sekurang-kurangnya '.self::MIN['educations'].')',
                'done' => $count('educations') >= self::MIN['educations']],
            ['key' => 'skills', 'label' => 'Kemahiran (sekurang-kurangnya '.self::MIN['skills'].')',
                'done' => $count('skills') >= self::MIN['skills']],
            ['key' => 'projects', 'label' => 'Projek (sekurang-kurangnya '.self::MIN['projects'].')',
                'done' => $count('projects') >= self::MIN['projects']],
        ];

        $done = count(array_filter($items, fn ($i) => $i['done']));
        $percent = (int) round($done / count($items) * 100);

        return ['percent' => $percent, 'complete' => $percent === 100, 'items' => $items];
    }
}
