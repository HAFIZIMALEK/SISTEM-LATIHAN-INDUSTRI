<?php

namespace App\Http\Controllers;

use App\Models\LetterSetting;
use App\Support\LetterPdf;
use Illuminate\Http\Request;

/** Admin & koordinator mengubah ayat surat permohonan LI (laluan dilindungi middleware role:admin,coordinator). */
class LetterTextController extends Controller
{
    public function edit()
    {
        return view('letter-text.edit', [
            's' => LetterSetting::current(),
            'defaults' => LetterSetting::TEXT_DEFAULTS,
            'placeholders' => LetterSetting::PLACEHOLDERS,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'subject_line' => ['required', 'string', 'max:500'],
            'opening_line' => ['required', 'string', 'max:500'],
            'body_paragraphs' => ['required', 'string', 'max:6000'],
            'closing_line' => ['required', 'string', 'max:500'],
        ]);

        // Normalkan hujung baris dan hadkan bilangan perenggan
        $data['body_paragraphs'] = str_replace("\r\n", "\n", trim($data['body_paragraphs']));
        $count = count(array_filter(preg_split('/\n{2,}/', $data['body_paragraphs'])));
        if ($count < 1 || $count > 12) {
            return back()->withInput()->withErrors(['body_paragraphs' => 'Perenggan mesti antara 1 hingga 12 (asingkan setiap perenggan dengan satu baris kosong).']);
        }

        LetterSetting::current()->update($data);

        return redirect()->route('letter-text.edit')->with('success', 'Ayat surat disimpan. Semua surat baharu akan menggunakan ayat ini.');
    }

    /** Pulihkan ayat asal templat UiTM */
    public function reset()
    {
        LetterSetting::current()->update(array_fill_keys(array_keys(LetterSetting::TEXT_DEFAULTS), null));

        return redirect()->route('letter-text.edit')->with('success', 'Ayat surat dipulihkan kepada ayat asal.');
    }

    public function preview()
    {
        return LetterPdf::make(LetterPdf::sample())->stream('pratonton-surat-li.pdf');
    }
}
