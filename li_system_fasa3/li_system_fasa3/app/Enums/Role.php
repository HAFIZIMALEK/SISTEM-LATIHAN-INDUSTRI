<?php

namespace App\Enums;

/**
 * Peranan dengan akaun. PIC industri tiada akaun (akses melalui signed URL, Fasa 6).
 */
enum Role: string
{
    case Admin = 'admin';
    case Coordinator = 'coordinator';
    case Student = 'student';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin Sistem',
            self::Coordinator => 'Koordinator LI',
            self::Student => 'Pelajar',
        };
    }

    /** Peranan kakitangan (boleh semak permohonan, logbook, resume pelajar) */
    public static function staff(): array
    {
        return [self::Admin->value, self::Coordinator->value];
    }
}
