<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use App\Models\Student;
use App\Support\ResumeProgress;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Resume pelajar (berdasarkan templat resume).
 * Pelajar: isi / kemaskini / pratonton / muat turun PDF resume sendiri.
 * Koordinator: lihat & muat turun resume mana-mana pelajar (route students.resume*).
 *
 * Setiap bahagian resume disimpan dalam jadual sendiri; had bilangan rekod
 * ditetapkan supaya resume muat dalam 1 muka surat A4 seperti templat.
 */
class ResumeController extends Controller
{
    /** relasi => had maksimum rekod */
    public const SECTIONS = [
        'educations' => 4,
        'experiences' => 5,
        'skills' => 10,
        'languages' => 5,
        'references' => 2,
        'projects' => 4,
    ];

    // ---------------------------------------------------------------- pelajar

    public function edit()
    {
        $student = $this->currentStudent();
        $resume = $student->resume ?? new Resume;

        if ($resume->exists) {
            $resume->loadAll();
        }

        return view('resumes.edit', [
            'student' => $student,
            'resume' => $resume,
            'limits' => self::SECTIONS,
            'progress' => ResumeProgress::for($resume),
        ]);
    }

    public function update(Request $request)
    {
        $student = $this->currentStudent();
        $this->dropEmptyRows($request);

        $data = $request->validate([
            'headline' => ['required', 'string', 'max:100'],
            'about' => ['nullable', 'string', 'max:800'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],

            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],

            'educations' => ['nullable', 'array', 'max:'.self::SECTIONS['educations']],
            'educations.*.institution' => ['required', 'string', 'max:150'],
            'educations.*.qualification' => ['nullable', 'string', 'max:150'],
            'educations.*.start_year' => ['required', 'integer', 'between:1950,2100'],
            'educations.*.end_year' => ['nullable', 'integer', 'between:1950,2100', 'gte:educations.*.start_year'],

            'experiences' => ['nullable', 'array', 'max:'.self::SECTIONS['experiences']],
            'experiences.*.position' => ['required', 'string', 'max:120'],
            'experiences.*.company' => ['required', 'string', 'max:150'],
            'experiences.*.start_year' => ['required', 'integer', 'between:1950,2100'],
            'experiences.*.end_year' => ['nullable', 'integer', 'between:1950,2100', 'gte:experiences.*.start_year'],
            'experiences.*.description' => ['nullable', 'string', 'max:300'],

            'skills' => ['nullable', 'array', 'max:'.self::SECTIONS['skills']],
            'skills.*.name' => ['required', 'string', 'max:60'],

            'languages' => ['nullable', 'array', 'max:'.self::SECTIONS['languages']],
            'languages.*.name' => ['required', 'string', 'max:60'],
            'languages.*.level' => ['nullable', 'string', 'max:30'],

            'projects' => ['nullable', 'array', 'max:'.self::SECTIONS['projects']],
            'projects.*.title' => ['required', 'string', 'max:150'],
            'projects.*.year' => ['nullable', 'integer', 'between:1950,2100'],
            'projects.*.description' => ['nullable', 'string', 'max:300'],

            'references' => ['nullable', 'array', 'max:'.self::SECTIONS['references']],
            'references.*.name' => ['required', 'string', 'max:120'],
            'references.*.position' => ['nullable', 'string', 'max:120'],
            'references.*.company' => ['nullable', 'string', 'max:150'],
            'references.*.phone' => ['nullable', 'string', 'max:20'],
            'references.*.email' => ['nullable', 'email', 'max:255'],
        ], [
            'educations.*.end_year.gte' => 'Tahun tamat mesti sama atau selepas tahun mula.',
            'experiences.*.end_year.gte' => 'Tahun tamat mesti sama atau selepas tahun mula.',
        ]);

        // Proses gambar dahulu (boleh gagal) sebelum menyentuh pangkalan data
        $newPhoto = $request->hasFile('photo') ? $this->storePhoto($request->file('photo')) : null;

        $oldPhoto = null;

        DB::transaction(function () use ($student, $data, $newPhoto, $request, &$oldPhoto) {
            $resume = Resume::firstOrNew(['student_id' => $student->id]);
            $oldPhoto = $resume->photo_path;

            $resume->headline = $data['headline'];
            $resume->about = $data['about'] ?? null;

            if ($newPhoto) {
                $resume->photo_path = $newPhoto;
            } elseif ($request->boolean('remove_photo')) {
                $resume->photo_path = null;
            }
            $resume->save();

            $resume->contact()->updateOrCreate([], [
                'phone' => $data['phone'],
                'email' => $data['email'],
                'address' => $data['address'] ?? null,
            ]);

            // Senarai berbilang rekod: padam & cipta semula ikut susunan borang
            foreach (array_keys(self::SECTIONS) as $relation) {
                $resume->{$relation}()->delete();
                foreach (array_values($data[$relation] ?? []) as $i => $row) {
                    $resume->{$relation}()->create($row + ['sort_order' => $i]);
                }
            }
        });

        // Buang fail gambar lama selepas transaksi berjaya
        $photoChanged = $newPhoto || $request->boolean('remove_photo');
        if ($oldPhoto && $photoChanged) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('resume.preview')->with('success', 'Resume berjaya disimpan.');
    }

    public function preview()
    {
        $student = $this->currentStudent();
        $resume = $student->resume;

        if (! $resume) {
            return redirect()->route('resume.edit')->with('error', 'Sila isi maklumat resume anda dahulu.');
        }

        return view('resumes.show', [
            'resume' => $resume->loadAll(),
            'student' => $student,
            'admin' => false,
        ]);
    }

    public function pdf()
    {
        $student = $this->currentStudent();
        abort_unless($student->resume, 404, 'Resume belum diisi.');

        return $this->downloadPdf($student->resume->loadAll());
    }

    // ---------------------------------------------------------------- koordinator

    public function showForStudent(Student $student)
    {
        $this->authorize('viewResume', $student);
        $student->load('user');
        $resume = $student->resume?->loadAll();

        return view('resumes.show', ['resume' => $resume, 'student' => $student, 'admin' => true]);
    }

    public function pdfForStudent(Student $student)
    {
        $this->authorize('viewResume', $student);
        abort_unless($student->resume, 404, 'Pelajar ini belum mengisi resume.');

        return $this->downloadPdf($student->resume->loadAll());
    }

    // ---------------------------------------------------------------- helpers

    private function downloadPdf(Resume $resume)
    {
        return Pdf::loadView('resumes.pdf', ['resume' => $resume, 'student' => $resume->student])
            ->setPaper('a4')
            ->download('resume-'.$resume->student->student_no.'.pdf');
    }

    /** Hanya pelajar (bukan koordinator) yang mempunyai profil pelajar boleh mengisi resume */
    private function currentStudent(): Student
    {
        $user = auth()->user();
        abort_if($user->isStaff() || ! $user->student, 403, 'Resume hanya untuk pelajar.');

        return $user->student;
    }

    /** Buang baris repeater yang kosong sepenuhnya supaya tidak gagal validasi */
    private function dropEmptyRows(Request $request): void
    {
        $clean = [];
        foreach (array_keys(self::SECTIONS) as $relation) {
            $rows = $request->input($relation);
            if (! is_array($rows)) {
                $clean[$relation] = [];

                continue;
            }
            $clean[$relation] = array_values(array_filter($rows, function ($row) {
                return is_array($row) && collect($row)->contains(fn ($v) => is_string($v) && trim($v) !== '');
            }));
        }
        $request->merge($clean);
    }

    /** Potong tengah kepada petak 400x400, simpan sebagai JPEG (latar putih untuk PNG lutsinar) */
    private function storePhoto(UploadedFile $file): string
    {
        $src = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if (! $src) {
            throw ValidationException::withMessages(['photo' => 'Gambar tidak dapat dibaca. Cuba fail JPG/PNG lain.']);
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $side = min($w, $h);

        $dst = imagecreatetruecolor(400, 400);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, intdiv($w - $side, 2), intdiv($h - $side, 2), 400, 400, $side, $side);

        ob_start();
        imagejpeg($dst, null, 88);
        $jpeg = ob_get_clean();

        $path = 'resume-photos/'.Str::uuid().'.jpg';
        Storage::disk('public')->put($path, $jpeg);

        return $path;
    }
}
