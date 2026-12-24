<?php

namespace App\Support;

use App\Models\Company;
use App\Models\LetterSetting;
use App\Models\Placement;
use App\Models\Student;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\HtmlString;

/** Menghasilkan surat permohonan LI (format surat rasmi UiTM) untuk satu permohonan. */
class LetterPdf
{
    private const MONTHS = ['Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun', 'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember'];

    public static function viewData(Placement $placement, ?LetterSetting $settings = null): array
    {
        $s = $settings ?? LetterSetting::current();
        $coordinator = $placement->coordinator;
        $now = now();

        $contactName = $coordinator?->name ?: $s->contact_name;
        $contactPhone = $coordinator?->phone ?: $s->contact_phone;
        $contactEmail = $coordinator?->email ?: $s->contact_email;

        $vars = [
            'nama_pelajar' => $placement->student->user->name,
            'no_pelajar' => $placement->student->student_no,
            'no_kp' => $placement->student->ic_no,
            'program' => $placement->student->programme,
            'syarikat' => $placement->company->name,
            'bandar' => $placement->company->city,
            'alamat_syarikat' => trim(implode(', ', array_filter([$placement->company->address, $placement->company->city, $placement->company->state]))),
            'jawatan' => $placement->job_title,
            'tarikh_mula' => self::date($placement->start_date),
            'tarikh_tamat' => self::date($placement->end_date),
            'minggu' => $placement->total_weeks,
            'institusi' => $s->institution_name,
            'fakulti' => $s->faculty_name ?: $s->institution_name,
            'kod_kursus' => $s->course_code,
            'pegawai' => $contactName,
            'telefon_pegawai' => $contactPhone,
            'emel_pegawai' => $contactEmail,
            'hubungi' => new HtmlString('<strong>'.e($contactName).'</strong>'.($contactPhone ? ' di talian '.e($contactPhone) : '').($contactEmail ? ' atau emel <strong>'.e($contactEmail).'</strong>' : '')),
        ];

        // Perenggan bernombor: dipisahkan baris kosong
        $paragraphs = collect(preg_split('/\R{2,}/', trim($s->text('body_paragraphs'))))
            ->map(fn ($p) => trim($p))->filter()->values()
            ->map(fn ($p) => self::fill($p, $vars))->all();

        return [
            'subjectHtml' => self::fill($s->text('subject_line'), $vars),
            'openingHtml' => self::fill($s->text('opening_line'), $vars),
            'closingHtml' => self::fill($s->text('closing_line'), $vars),
            'paragraphs' => $paragraphs,
            'placement' => $placement,
            // Resume pelajar, dilampirkan pada muka surat selepas surat (null jika belum diisi)
            'resume' => $placement->student->resume?->loadAll(),
            's' => $s,
            'logo' => $s->imageUri('logo_path') ?? self::defaultLogo(),
            'banner' => $s->imageUri('banner_path'),
            'signature' => $s->imageUri('signature_path'),
            'qr' => Qr::dataUri(route('placements.verify', $placement->verify_token), 5),
            'refNo' => sprintf('%s/%s/%04d', $s->ref_prefix ?: 'LI', $now->year, $placement->id),
            'dateText' => $now->day.' '.self::MONTHS[$now->month - 1].' '.$now->year,
        ];
    }

    private static function date($d): string
    {
        return $d->day.' '.self::MONTHS[$d->month - 1].' '.$d->year;
    }

    /**
     * Isi placeholder {kunci} dan tukar **teks** kepada tebal. Semua input dilepaskan (escape) dahulu,
     * jadi ayat yang ditaip pengguna tidak boleh menyuntik HTML. Placeholder tidak dikenali dibiarkan.
     */
    public static function fill(string $template, array $vars): HtmlString
    {
        // Tebal diproses pada templat SEBELUM placeholder diisi, supaya nilai kosong/berbintang tidak merosakkan pasangan **
        $html = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', e($template));
        // e() membiarkan HtmlString (nilai yang sudah dilepaskan, cth. 'hubungi') dan melepaskan selebihnya
        $html = preg_replace_callback('/\{([a-z_]+)\}/', fn ($m) => array_key_exists($m[1], $vars) ? e($vars[$m[1]]) : $m[0], $html);

        return new HtmlString(nl2br($html));
    }

    public static function make(Placement $placement, ?LetterSetting $settings = null)
    {
        $placement->loadMissing(['student.user', 'company', 'coordinator']);

        $data = self::viewData($placement, $settings);
        $render = function (array $extra) use ($data) {
            $pdf = Pdf::loadView('placements.pdf-one', $extra + $data)->setPaper('a4');
            $pdf->render();

            return $pdf;
        };
        $pages = fn ($pdf) => $pdf->getDomPDF()->getCanvas()->get_page_count();

        if (! $data['resume']) {
            return $render([]);
        }

        // Kecilkan resume yang panjang sehingga lampiran muat dalam satu muka surat
        $target = $pages($render(['resume' => null])) + 1;
        foreach ([0.74, 0.66, 0.58, 0.5, 0.42] as $scale) {
            $pdf = $render(['resumeScale' => $scale]);
            if ($pages($pdf) <= $target) {
                break;
            }
        }

        return $pdf;
    }

    /** Permohonan contoh (tidak disimpan) untuk pratonton tetapan surat */
    public static function sample(): Placement
    {
        $user = new User(['name' => 'Ahmad Faiz bin Ali', 'email' => 'student@contoh.test']);
        $student = new Student(['student_no' => '2023123456', 'ic_no' => '030101-10-1234', 'programme' => 'CS110 - Diploma in Information Management', 'semester' => 4]);
        $student->setRelation('user', $user);
        $company = new Company(['name' => 'Syarikat Contoh Sdn Bhd', 'address' => 'Jalan Contoh 1', 'city' => 'Kuala Lumpur', 'state' => 'Wilayah Persekutuan']);
        $placement = new Placement(['job_title' => 'Web Developer', 'start_date' => now()->addMonth(), 'end_date' => now()->addMonths(6), 'status' => 'approved', 'verify_token' => 'contoh-pratonton']);
        $placement->id = 1;
        $placement->setRelation('student', $student);
        $placement->setRelation('company', $company);
        $placement->setRelation('coordinator', null);

        return $placement;
    }

    /** Logo UiTM lalai apabila admin belum memuat naik logo dalam Tetapan surat */
    public static function defaultLogo(): ?string
    {
        $path = public_path('images/logo-uitm.png');

        return is_file($path) ? 'data:image/png;base64,'.base64_encode((string) file_get_contents($path)) : null;
    }
}
