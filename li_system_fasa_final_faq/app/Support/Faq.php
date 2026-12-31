<?php

namespace App\Support;

/**
 * Kandungan soalan lazim (FAQ) Sistem LI.
 * Digunakan oleh halaman FAQ dan juga sebagai rujukan Pembantu AI.
 */
class Faq
{
    public const CATEGORIES = [
        'umum' => 'Umum',
        'mohon' => 'Permohonan',
        'logbook' => 'Logbook',
        'sv' => 'SV syarikat',
        'selamat' => 'Keselamatan',
    ];

    /** [kategori, soalan, jawapan (HTML ringkas)] */
    public const ITEMS = [
        ['umum', 'Apakah Sistem LI?', 'Sistem LI ialah aplikasi web untuk menguruskan latihan industri pelajar, daripada permohonan penempatan hingga pengesahan logbook mingguan dan temu bual dengan penyelia (SV) syarikat. Ia dibangunkan sebagai projek kumpulan IMS566.'],
        ['umum', 'Siapakah pengguna sistem ini?', 'Terdapat empat jenis pengguna: <b>pelajar</b> (resume, permohonan, logbook), <b>koordinator LI</b> (semak permohonan, sahkan logbook, temu bual SV), <b>admin sistem</b> (semua tugas koordinator serta urus koordinator, program, semester, surat dan laporan) dan <b>SV syarikat</b> (ulas dan sahkan logbook pelajar di syarikatnya).'],
        ['umum', 'Bagaimanakah akaun koordinator dicipta?', 'Akaun koordinator LI dicipta oleh admin sistem. Koordinator hanya nampak permohonan yang memilihnya dan pelajar dalam program seliaannya, manakala admin nampak semua.'],
        ['umum', 'Bolehkah sistem ini digunakan di telefon?', 'Boleh. Paparan sistem sesuai untuk telefon dan tablet, menyokong mod gelap, dan boleh dipasang seperti aplikasi (PWA) pada pelayar yang menyokongnya.'],
        ['umum', 'Bagaimanakah syarikat menyemak sama ada surat LI itu tulen?', 'Setiap surat LI mempunyai kod QR. Sesiapa yang mengimbasnya akan dibawa ke halaman pengesahan sistem tanpa perlu log masuk.'],

        ['mohon', 'Bilakah saya boleh memohon penempatan LI?', 'Anda perlu melengkapkan resume dalam sistem sehingga <b>100%</b> terlebih dahulu. Selepas itu barulah borang permohonan penempatan boleh dihantar.'],
        ['mohon', 'Apakah maklumat yang perlu diisi semasa memohon?', 'Anda memilih syarikat, semester LI dan koordinator, serta mengisi jawatan dan maklumat penyelia (SV) di syarikat tersebut.'],
        ['mohon', 'Bagaimanakah saya menghantar surat LI kepada syarikat?', 'Muat turun Surat LI (PDF) daripada permohonan anda dan emelkan terus kepada syarikat melalui sistem. Koordinator anda akan menerima salinan (CC) emel tersebut.'],
        ['mohon', 'Bolehkah saya mengubah atau memadam permohonan?', 'Boleh, selagi permohonan masih berstatus <b>pending</b>. Selepas koordinator meluluskan atau menolaknya, permohonan tidak lagi boleh diubah.'],
        ['mohon', 'Bagaimanakah saya tahu keputusan permohonan?', 'Anda akan menerima notifikasi melalui ikon loceng di dashboard apabila koordinator meluluskan atau menolak permohonan. Jika ditolak, anda boleh memohon semula.'],

        ['logbook', 'Bilakah logbook perlu diisi?', 'Logbook diisi setiap minggu sepanjang latihan industri. Setiap catatan mingguan boleh disertakan dengan gambar sebagai bukti aktiviti.'],
        ['logbook', 'Siapakah yang mengesahkan logbook saya?', 'SV syarikat akan mengulas atau mengesahkan logbook dahulu, kemudian koordinator LI membuat pengesahan akhir.'],
        ['logbook', 'Apakah beza antara ulasan dan pengesahan SV?', 'Jika SV hanya memberi <b>ulasan</b>, anda masih boleh membuat pembetulan. Apabila SV <b>mengesahkan</b>, logbook minggu itu akan dikunci.'],
        ['logbook', 'Bagaimana jika syarikat saya tiada SV aktif dalam sistem?', 'Koordinator boleh mengesahkan logbook anda secara terus supaya anda tidak tersekat.'],
        ['logbook', 'Bolehkah saya memuat turun buku log?', 'Boleh. Sistem menjana buku log mengikut templat Practical Training Log Book dalam format PDF.'],

        ['sv', 'Adakah SV syarikat perlu mendaftar akaun?', 'Tidak. Selepas koordinator memberi akses, SV menerima pautan khas melalui emel dan boleh terus masuk ke portal SV tanpa akaun atau kata laluan.'],
        ['sv', 'Apakah yang boleh dilakukan oleh SV dalam portal?', 'SV boleh melihat pelajar yang diluluskan di syarikatnya, mengulas dan mengesahkan logbook, serta mengesahkan atau meminta masa lain bagi jemputan temu bual daripada koordinator.'],
        ['sv', 'Berapa lamakah akses SV sah?', 'Akses SV kekal sehingga 30 hari selepas tamat tempoh LI. Koordinator boleh membatalkan akses pada bila-bila masa dan pautan akan terus tidak berfungsi.'],
        ['sv', 'Bagaimanakah temu bual dengan SV dijalankan?', 'Koordinator menetapkan masa dan cara temu bual, sama ada dalam talian, melalui telefon atau lawatan. Selepas itu koordinator merekod penilaian, jawapan dan rumusan dalam sistem.'],

        ['selamat', 'Adakah sijil dan gambar logbook saya selamat?', 'Ya. Gambar bukti logbook dan sijil hanya boleh dibuka melalui sistem selepas kebenaran disemak, dan fail sijil turut disulitkan.'],
        ['selamat', 'Apakah maklumat saya yang tidak dapat dilihat oleh SV?', 'SV tidak nampak No. kad pengenalan, tarikh lahir, alamat rumah, CGPA, elaun, rujukan resume atau fail sijil anda.'],
        ['selamat', 'Mengapa log masuk saya disekat seketika?', 'Untuk keselamatan, percubaan log masuk dihadkan kepada 10 kali seminit. Tunggu sebentar dan cuba semula.'],
    ];

    /** Senarai FAQ dalam teks biasa, untuk dimasukkan ke dalam arahan model AI */
    public static function asContext(): string
    {
        return collect(self::ITEMS)
            ->map(fn ($f) => 'S: '.$f[1]."\nJ: ".strip_tags($f[2]))
            ->implode("\n\n");
    }

    /**
     * Cari jawapan FAQ yang paling hampir dengan soalan (tanpa AI).
     * Skor = bilangan kata kunci soalan yang muncul dalam soalan + jawapan FAQ.
     *
     * @return array{0: string, 1: string}|null [soalan, jawapan teks]
     */
    public static function bestMatch(string $question): ?array
    {
        $stop = ['apa', 'apakah', 'bagaimana', 'bagaimanakah', 'boleh', 'bolehkah', 'saya', 'yang', 'dan', 'atau', 'untuk', 'dengan',
            'ini', 'itu', 'ke', 'di', 'dalam', 'pada', 'adakah', 'bila', 'bilakah', 'siapa', 'siapakah', 'mana', 'kah', 'nak', 'macam', 'mana'];
        $words = collect(preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($question)))
            ->filter(fn ($w) => mb_strlen($w) > 1 && ! in_array($w, $stop, true))
            ->unique();
        if ($words->isEmpty()) {
            return null;
        }

        $best = null;
        $bestScore = 0;
        foreach (self::ITEMS as [, $q, $ans]) {
            $hayQ = mb_strtolower($q);
            $hayA = mb_strtolower(strip_tags($ans));
            $score = $words->sum(fn ($w) => (str_contains($hayQ, $w) ? 2 : 0) + (str_contains($hayA, $w) ? 1 : 0));
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = [$q, strip_tags($ans)];
            }
        }

        return $bestScore >= 2 ? $best : null;
    }
}
