<?php

namespace App\Http\Controllers;

use App\Models\ResumeCertificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\HeaderUtils;

/** Muat naik, lihat dan padam sijil pelajar (disulitkan, akses berpolisi). */
class CertificateController extends Controller
{
    public function store(Request $request)
    {
        $this->authorize('create', ResumeCertificate::class);

        $resume = $request->user()->student->resume;

        if (! $resume) {
            return redirect()->route('resume.edit')->with('error', 'Simpan resume anda dahulu sebelum memuat naik sijil.');
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'issuer' => ['nullable', 'string', 'max:150'],
            'issued_year' => ['nullable', 'integer', 'between:1950,2100'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:3072'],
        ], [
            'file.max' => 'Saiz sijil melebihi 3MB.',
            'file.mimes' => 'Sijil mesti dalam format PDF, JPG atau PNG.',
        ]);

        if ($resume->certificates()->count() >= ResumeCertificate::MAX_PER_RESUME) {
            return back()->withErrors(['file' => 'Had maksimum '.ResumeCertificate::MAX_PER_RESUME.' sijil telah dicapai.']);
        }

        $file = $request->file('file');
        $mime = $file->getMimeType(); // dikesan daripada kandungan sebenar, bukan nama fail

        if (! in_array($mime, ResumeCertificate::ALLOWED_MIMES, true)) {
            return back()->withErrors(['file' => 'Kandungan fail bukan PDF/JPG/PNG yang sah.']);
        }

        $resume->certificates()->create([
            'title' => $data['title'],
            'issuer' => $data['issuer'] ?? null,
            'issued_year' => $data['issued_year'] ?? null,
            'path' => ResumeCertificate::storeEncrypted($file->get()),
            'original_name' => $file->getClientOriginalName(),
            'mime' => $mime,
            'size' => $file->getSize(),
        ]);

        return redirect()->to(route('resume.edit').'#sijil')->with('success', 'Sijil berjaya dimuat naik dan disulitkan.');
    }

    public function show(ResumeCertificate $certificate)
    {
        $this->authorize('view', $certificate);

        $contents = $certificate->decryptedContents();
        abort_if($contents === null, 404, 'Fail sijil tidak dijumpai atau tidak dapat dinyahsulit.');

        return response($contents, 200, [
            'Content-Type' => $certificate->mime,
            'Content-Disposition' => HeaderUtils::makeDisposition(
                HeaderUtils::DISPOSITION_INLINE,
                $certificate->original_name,
                'sijil.'.($certificate->mime === 'application/pdf' ? 'pdf' : 'bin')
            ),
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function destroy(ResumeCertificate $certificate)
    {
        $this->authorize('delete', $certificate);

        $certificate->delete(); // fail disulitkan dibuang oleh model

        return redirect()->to(route('resume.edit').'#sijil')->with('success', 'Sijil dipadam.');
    }
}
