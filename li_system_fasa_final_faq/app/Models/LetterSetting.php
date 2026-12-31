<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/** Tetapan surat permohonan LI (letterhead, penandatangan). Hanya satu baris; diurus admin. */
class LetterSetting extends Model
{
    protected $fillable = [
        'institution_name', 'faculty_name', 'address', 'phone', 'fax', 'website', 'logo_path', 'banner_path',
        'ref_prefix', 'course_code', 'contact_name', 'contact_phone', 'contact_email',
        'signatory_name', 'signatory_title', 'signature_path', 'closing_note', 'tagline',
        'subject_line', 'opening_line', 'body_paragraphs', 'closing_line',
    ];

    public const DEFAULTS = [
        'institution_name' => 'Universiti Teknologi MARA',
        'faculty_name' => 'Fakulti / Akademi Anda',
        'address' => 'Alamat kampus, Poskod Bandar, Negeri, MALAYSIA',
        'phone' => '+603-0000 0000',
        'fax' => '+603-0000 0001',
        'website' => 'https://www.uitm.edu.my',
        'ref_prefix' => '100-LI',
        'course_code' => 'IMS566',
        'contact_name' => 'Koordinator Latihan Industri',
        'contact_phone' => '03-0000 0000',
        'contact_email' => 'li@universiti.edu.my',
        'signatory_name' => 'NAMA PENANDATANGAN',
        'signatory_title' => 'Timbalan Dekan (Hal Ehwal Akademik & Antarabangsa)',
        'closing_note' => '...disertakan cv pelajar',
        'tagline' => 'Integrated, Moderate & Contemporary',
    ];

    /**
     * Ayat lalai surat. Placeholder dalam {kurungan} diisi automatik; **teks** dicetak tebal.
     * Perenggan dipisahkan dengan baris kosong dan dinomborkan bermula 2 (seperti templat UiTM).
     */
    public const TEXT_DEFAULTS = [
        'subject_line' => 'PERMOHONAN MENJALANI LATIHAN INDUSTRI / PRAKTIKAL BAGI PELAJAR {fakulti}, {institusi}',
        'opening_line' => 'Dengan hormatnya perkara di atas dirujuk.',
        'body_paragraphs' => "Untuk pengetahuan pihak tuan, pelajar program **{program}** di {fakulti}, {institusi} dikehendaki menjalani latihan industri bagi memenuhi keperluan kursus **{kod_kursus}**. Latihan ini mengambil masa selama **{minggu} minggu** dan merupakan salah satu syarat lulus pengajian.\n\n"
            ."Sehubungan dengan itu, pihak kami ingin memohon jasa baik pihak tuan untuk menempatkan pelajar tersebut bagi menjalani latihan industri di **{syarikat}**, {bandar} dalam bidang **{jawatan}** yang dianggarkan bermula pada **{tarikh_mula}** hingga **{tarikh_tamat}**.\n\n"
            ."Pihak kami berharap agar latihan industri ini dapat membantu proses pembelajaran serta memberikan persediaan mental dan fizikal kepada pelajar sebelum mereka menceburkan diri di dalam bidang berkenaan.\n\n"
            ."Kami amat berharap pihak tuan dapat memberi maklum balas dengan kadar segera.\n\n"
            ."Sekiranya terdapat sebarang kemusykilan, sila hubungi {hubungi}.\n\n"
            .'Kami amat mengharapkan maklum balas yang seberapa segera daripada pihak tuan. Segala kerjasama dan pertimbangan daripada pihak tuan amatlah kami hargai dan didahului dengan ucapan terima kasih.',
        'closing_line' => 'Sekian, terima kasih.',
    ];

    /** Placeholder yang tersedia: kunci => penerangan (dipaparkan pada halaman edit) */
    public const PLACEHOLDERS = [
        'nama_pelajar' => 'Nama pelajar', 'no_pelajar' => 'No. pelajar', 'no_kp' => 'No. kad pengenalan', 'program' => 'Program pelajar',
        'syarikat' => 'Nama syarikat', 'bandar' => 'Bandar syarikat', 'alamat_syarikat' => 'Alamat syarikat', 'jawatan' => 'Jawatan / tajuk latihan',
        'tarikh_mula' => 'Tarikh mula LI', 'tarikh_tamat' => 'Tarikh tamat LI', 'minggu' => 'Bilangan minggu',
        'institusi' => 'Nama institusi', 'fakulti' => 'Fakulti / akademi', 'kod_kursus' => 'Kod kursus LI',
        'pegawai' => 'Nama pegawai dihubungi', 'telefon_pegawai' => 'Telefon pegawai', 'emel_pegawai' => 'Emel pegawai',
        'hubungi' => 'Ayat hubungan penuh (nama, telefon, emel)',
    ];

    /** Ayat tersuai, atau ayat lalai jika belum diubah */
    public function text(string $key): string
    {
        return filled($this->{$key}) ? $this->{$key} : self::TEXT_DEFAULTS[$key];
    }

    public static function current(): self
    {
        return static::first() ?? static::create(self::DEFAULTS);
    }

    /** Imej tersimpan sebagai data URI (supaya boleh dibenamkan terus dalam PDF); null jika tiada */
    public function imageUri(string $column): ?string
    {
        $path = $this->{$column};
        if (! $path || ! Storage::disk('local')->exists($path)) {
            return null;
        }

        return 'data:image/png;base64,'.base64_encode(Storage::disk('local')->get($path));
    }
}
