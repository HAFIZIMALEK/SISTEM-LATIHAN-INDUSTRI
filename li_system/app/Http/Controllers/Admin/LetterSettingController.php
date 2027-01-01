<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LetterSetting;
use App\Support\LetterPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Admin mengubah letterhead, rujukan, penandatangan dan nota pada surat permohonan LI. */
class LetterSettingController extends Controller
{
    /** Lajur imej => lebar maksimum (px) selepas dikecilkan */
    private const IMAGES = ['logo' => ['logo_path', 600], 'banner' => ['banner_path', 1600], 'signature' => ['signature_path', 600]];

    public function edit()
    {
        return view('admin.letter.edit', ['s' => LetterSetting::current()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'institution_name' => ['required', 'string', 'max:255'],
            'faculty_name' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:60'],
            'fax' => ['nullable', 'string', 'max:60'],
            'website' => ['nullable', 'string', 'max:255'],
            'ref_prefix' => ['required', 'string', 'max:40'],
            'course_code' => ['required', 'string', 'max:40'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:60'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'signatory_name' => ['required', 'string', 'max:255'],
            'signatory_title' => ['nullable', 'string', 'max:255'],
            'closing_note' => ['nullable', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'signature' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $setting = LetterSetting::current();
        $setting->fill(collect($data)->except(['logo', 'banner', 'signature'])->all());

        foreach (self::IMAGES as $field => [$column, $maxWidth]) {
            if ($request->hasFile($field)) {
                $this->deleteImage($setting->{$column});
                $setting->{$column} = $this->storeImage($request->file($field)->getRealPath(), $field, $maxWidth);
            } elseif ($request->boolean('remove_'.$field)) {
                $this->deleteImage($setting->{$column});
                $setting->{$column} = null;
            }
        }
        $setting->save();

        return redirect()->route('admin.letter.edit')->with('success', 'Tetapan surat disimpan.');
    }

    /** Pratonton surat dengan data contoh (menggunakan tetapan semasa) */
    public function preview()
    {
        return LetterPdf::make(LetterPdf::sample())->stream('pratonton-surat-li.pdf');
    }

    /** Papar imej tetapan (untuk pratonton dalam borang). Admin sahaja melalui laluan role:admin. */
    public function image(string $type)
    {
        abort_unless(isset(self::IMAGES[$type]), 404);
        $path = LetterSetting::current()->{self::IMAGES[$type][0]};
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path), ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    /** Hasilkan semula sebagai PNG (mengekalkan lutsinar, membuang metadata) dan kecilkan jika perlu */
    private function storeImage(string $path, string $prefix, int $maxWidth): string
    {
        $src = @imagecreatefromstring((string) file_get_contents($path));
        abort_unless($src, 422, 'Fail gambar tidak sah.');

        $w = imagesx($src);
        $h = imagesy($src);
        if ($w > $maxWidth) {
            $src = imagescale($src, $maxWidth);
        }
        imagealphablending($src, false);
        imagesavealpha($src, true);

        ob_start();
        imagepng($src, null, 6);
        $png = ob_get_clean();

        $name = 'letter/'.$prefix.'-'.bin2hex(random_bytes(6)).'.png';
        Storage::disk('local')->put($name, $png);

        return $name;
    }

    private function deleteImage(?string $path): void
    {
        if ($path) {
            Storage::disk('local')->delete($path);
        }
    }
}
