<?php

namespace App\Support;

use App\Models\Logbook;
use App\Models\LogbookImage;
use App\Models\LetterSetting;
use App\Models\Placement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

/**
 * Menghasilkan "Practical Training Log Book" (templat UiTM): kulit, arahan, maklumat pelajar,
 * jadual bergaris 34 baris setiap muka surat, dan lampiran gambar bukti.
 */
class LogbookPdf
{
    public const ROWS = 34;

    /** Muka surat bergaris kosong jika pelajar belum mengisi logbook */
    private const BLANK_PAGES = 2;

    /** Lebar teks (pt) dan saiz fon bagi lajur kerja dan ulasan; mesti sepadan dengan logbooks/pdf.blade.php */
    private const WORK = [300, 8];

    private const REMARK = [92, 7];

    public static function make(Placement $placement)
    {
        $placement->loadMissing(['student.user', 'company']);
        $logbooks = $placement->logbooks()->with('images')->orderBy('week_no')->get();
        $settings = LetterSetting::current();

        return Pdf::loadView('logbooks.pdf', [
            'placement' => $placement,
            'student' => $placement->student,
            'logo' => $settings->imageUri('logo_path') ?? LetterPdf::defaultLogo(),
            'pages' => self::pages($logbooks),
            'evidence' => $logbooks->flatMap(fn (Logbook $l) => $l->images->map(fn (LogbookImage $i) => [
                'week' => $l->week_no,
                'src' => self::imageUri($i),
            ]))->filter(fn ($e) => $e['src'] !== null)->values()->chunk(4),
        ])->setPaper('a4');
    }

    /**
     * Susun catatan mingguan ke dalam baris, kemudian pecahkan kepada muka surat 34 baris.
     *
     * @return array<int,array<int,array{date:string,work:string,remark:string,head:bool}>>
     */
    private static function pages($logbooks): array
    {
        $blank = ['date' => '', 'work' => '', 'remark' => '', 'head' => false];
        $rows = [];

        foreach ($logbooks as $l) {
            $work = array_merge(
                self::wrap($l->activities, ...self::WORK),
                filled($l->learning_outcome) ? array_merge([''], self::wrap('Knowledge / experience gained: '.$l->learning_outcome, ...self::WORK)) : [],
            );
            $remark = array_merge(
                filled($l->sv_comment) ? self::wrap($l->sv_comment, ...self::REMARK) : [],
                $l->sv_verified_at ? self::wrap('SV: '.$l->sv_name.' '.$l->svVerifiedDate(), ...self::REMARK) : [],
                filled($l->comment) ? self::wrap($l->comment, ...self::REMARK) : [],
                $l->status === 'verified' ? ['Verified '.$l->updated_at->format('d/m/Y')] : [],
            );
            $dates = [$l->week_start->format('d/m/Y'), 'to', $l->week_end->format('d/m/Y')];

            // Jangan tinggalkan tajuk minggu bersendirian di hujung muka surat
            $left = self::ROWS - count($rows) % self::ROWS;
            if ($left < 4) {
                array_push($rows, ...array_fill(0, $left, $blank));
            }

            $height = max(count($work) + 1, count($remark), 3);
            for ($i = 0; $i < $height; $i++) {
                $rows[] = [
                    'date' => $dates[$i] ?? '',
                    'work' => $i === 0 ? 'Week '.$l->week_no : ($work[$i - 1] ?? ''),
                    'remark' => $remark[$i] ?? '',
                    'head' => $i === 0,
                ];
            }

            if (count($rows) % self::ROWS !== 0) {
                $rows[] = $blank;
            }
        }

        $total = $rows === [] ? self::BLANK_PAGES * self::ROWS : (int) ceil(count($rows) / self::ROWS) * self::ROWS;

        return array_chunk(array_pad($rows, $total, $blank), self::ROWS);
    }

    /** Pecahkan teks kepada baris yang muat dalam lajur, menggunakan ukuran fon sebenar dompdf */
    private static function wrap(string $text, float $width, float $size): array
    {
        $metrics = app('dompdf')->getFontMetrics();
        $font = $metrics->getFont('DejaVu Sans');
        $fits = fn (string $s) => $metrics->getTextWidth($s, $font, $size) <= $width;
        $lines = [];

        foreach (preg_split('/\R/u', trim($text)) as $paragraph) {
            $line = '';
            foreach (preg_split('/\s+/u', trim($paragraph)) as $word) {
                $try = $line === '' ? $word : $line.' '.$word;
                if ($fits($try)) {
                    $line = $try;

                    continue;
                }
                if ($line !== '') {
                    $lines[] = $line;
                }
                // Perkataan (cth. URL) yang lebih panjang daripada lajur
                while (! $fits($word)) {
                    $n = mb_strlen($word) - 1;
                    while ($n > 1 && ! $fits(mb_substr($word, 0, $n))) {
                        $n--;
                    }
                    $lines[] = mb_substr($word, 0, $n);
                    $word = mb_substr($word, $n);
                }
                $line = $word;
            }
            $lines[] = $line;
        }

        return $lines;
    }

    /** Gambar bukti dikecilkan (maksimum 900px) supaya PDF ringan; null jika fail tiada atau rosak */
    private static function imageUri(LogbookImage $image): ?string
    {
        $disk = Storage::disk(LogbookImage::DISK);
        if (! $disk->exists($image->image_path)) {
            return null;
        }

        $src = @imagecreatefromstring($disk->get($image->image_path));
        if (! $src) {
            return null;
        }

        // Gambar telefon: ikut orientasi EXIF
        $exif = function_exists('exif_read_data') ? @exif_read_data($disk->path($image->image_path)) : false;
        $angle = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;

        $scale = min(1, 900 / max(imagesx($src), imagesy($src)));
        $w = max(1, (int) round(imagesx($src) * $scale));
        $h = max(1, (int) round(imagesy($src) * $scale));
        $dst = imagecreatetruecolor($w, $h);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, imagesx($src), imagesy($src));
        unset($src);
        if ($angle) {
            $dst = imagerotate($dst, $angle, 0);
        }

        ob_start();
        imagejpeg($dst, null, 80);

        return 'data:image/jpeg;base64,'.base64_encode((string) ob_get_clean());
    }
}
