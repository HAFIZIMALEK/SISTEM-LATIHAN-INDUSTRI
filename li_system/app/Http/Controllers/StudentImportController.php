<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Support\StudentImport;
use Illuminate\Http\Request;

/** Akaun pelajar pukal (admin & koordinator). */
class StudentImportController extends Controller
{
    public function create(Request $request)
    {
        $this->authorize('viewAny', Student::class);
        $programmes = $request->user()->isAdmin()
            ? \App\Models\Programme::orderBy('code')->get()
            : $request->user()->programmes()->orderBy('code')->get();

        return view('students.import', compact('programmes'));
    }

    public function template()
    {
        $this->authorize('viewAny', Student::class);

        return response()->streamDownload(function () {
            echo "\xEF\xBB\xBF".implode(',', StudentImport::COLUMNS)."\r\n";
        }, 'templat-akaun-pelajar.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function store(Request $request)
    {
        $this->authorize('viewAny', Student::class);
        $request->validate(
            ['file' => ['required', 'file', 'extensions:csv,txt', 'max:1024']],
            ['file.extensions' => 'Muat naik fail CSV. Dalam Excel: File > Save As > CSV.', 'file.required' => 'Pilih fail CSV dahulu.']
        );

        try {
            $rows = StudentImport::read($request->file('file')->getRealPath());
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }

        set_time_limit(0);
        $result = StudentImport::create($rows, $request->user());

        // Jika pelayan emel tidak dapat dihubungi, jangan cuba berulang kali
        $unsent = 0;
        $mailDown = false;
        foreach ($result['created'] as $user) {
            if ($mailDown || ! StudentImport::invite($user)) {
                $mailDown = true;
                $unsent++;
            }
        }

        return redirect()->route('students.import')->with('result', [
            'created' => count($result['created']),
            'errors' => $result['errors'],
            'unsent' => $unsent,
        ]);
    }

    /** Hantar semula pautan (tamat tempoh atau emel gagal) */
    public function resend(Student $student)
    {
        $this->authorize('view', $student);

        return StudentImport::invite($student->user)
            ? back()->with('success', 'Pautan kata laluan dihantar ke '.$student->user->email.'.')
            : back()->with('error', 'Emel gagal dihantar. Pastikan Mailpit sedang berjalan.');
    }
}
