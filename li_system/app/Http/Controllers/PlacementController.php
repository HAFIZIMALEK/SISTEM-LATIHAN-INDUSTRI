<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Placement;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use App\Notifications\StudentAlert;
use App\Support\Sort;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Borang Permohonan Penempatan LI.
 * Pelajar: Create / Read / Update / Delete permohonan sendiri (selagi pending).
 * Koordinator: Read semua, semak (lulus/tolak) dan padam.
 */
class PlacementController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Placement::class);

        $placements = $this->sortedQuery($request)
            ->paginate(10)
            ->withQueryString();

        return view('placements.index', compact('placements'));
    }

    public function create()
    {
        $user = auth()->user();

        if ($user->isStudent() && $user->student && ! $user->student->hasCompleteResume()) {
            return redirect()->route('resume.edit')
                ->with('error', 'Lengkapkan resume anda (100%) sebelum membuat permohonan.');
        }

        $this->authorize('create', Placement::class);
        $student = auth()->user()->student;

        return view('placements.create', $this->formData($student));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Placement::class);

        $data = $this->validated($request, $request->user()->student);
        $data['status'] = 'pending';

        $placement = $request->user()->student->placements()->create($data);

        return redirect()->route('placements.show', $placement)
            ->with('success', 'Permohonan penempatan LI berjaya dihantar.');
    }

    public function show(Placement $placement)
    {
        $this->authorize('view', $placement);
        $placement->load(['student.user', 'company', 'logbooks', 'semester', 'coordinator']);
        if (auth()->user()->isStaff()) {
            $placement->load('company.supervisors');
        }

        return view('placements.show', compact('placement'));
    }

    public function edit(Placement $placement)
    {
        $this->authorize('update', $placement);

        return view('placements.edit', ['placement' => $placement] + $this->formData($placement->student, $placement));
    }

    public function update(Request $request, Placement $placement)
    {
        $this->authorize('update', $placement);
        // Butiran berubah: surat lama tidak lagi tepat, jadi pelajar perlu muat turun semula
        $placement->update($this->validated($request, $placement->student, $placement)
            + ['letter_downloaded_at' => null, 'emailed_at' => null]);

        return redirect()->route('placements.show', $placement)
            ->with('success', 'Permohonan berjaya dikemaskini.');
    }

    public function destroy(Placement $placement)
    {
        $this->authorize('delete', $placement);

        if (auth()->user()->isStaff()) {
            $placement->student->user->notify(StudentAlert::placementDeleted($placement));
        }

        $placement->delete();

        return redirect()->route('placements.index')->with('success', 'Permohonan dipadam.');
    }

    /** Koordinator meluluskan / menolak permohonan */
    public function review(Request $request, Placement $placement)
    {
        $this->authorize('review', $placement);

        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $placement->update($data);

        // Beritahu pelajar hanya jika ada perubahan yang perlu mereka tahu
        $statusChanged = $placement->wasChanged('status');
        if ($statusChanged || ($placement->wasChanged('remarks') && filled($placement->remarks))) {
            $placement->student->user->notify(StudentAlert::placementReviewed($placement, $statusChanged));
        }

        return back()->with('success', 'Status permohonan dikemaskini.');
    }

    /** Eksport senarai penempatan (ikut penapis semasa) ke PDF */
    public function exportList(Request $request)
    {
        $this->authorize('viewAny', Placement::class);

        $placements = $this->sortedQuery($request)->get();

        $pdf = Pdf::loadView('placements.pdf-list', [
            'placements' => $placements,
            'generatedAt' => now(),
            'filters' => $request->only(['q', 'status']),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('senarai-penempatan-li-'.now()->format('Ymd').'.pdf');
    }

    /** Surat permohonan LI (format surat rasmi) dalam PDF */
    public function exportOne(Placement $placement)
    {
        $this->authorize('downloadLetter', $placement);

        $response = \App\Support\LetterPdf::make($placement)
            ->download('surat-li-'.$placement->student->student_no.'.pdf');

        // Buka butang emel untuk pelajar selepas surat berjaya dijana
        if (auth()->id() === $placement->student->user_id) {
            $placement->update(['letter_downloaded_at' => now()]);
        }

        return $response;
    }

    // ---------------------------------------------------------------- helpers

    /** Permohonan ditapis dan disusun (senarai dan eksport PDF); asalnya terbaharu dahulu */
    private function sortedQuery(Request $request)
    {
        $query = $this->filteredQuery($request);
        $columns = [
            'pelajar' => User::select('users.name')->join('students', 'students.user_id', '=', 'users.id')
                ->whereColumn('students.id', 'placements.student_id'),
            'syarikat' => Company::select('name')->whereColumn('companies.id', 'placements.company_id'),
            'jawatan' => 'job_title', 'tempoh' => 'start_date', 'status' => 'status',
        ];

        return Sort::apply($query, $request, $columns) ? $query : $query->latest();
    }

    private function filteredQuery(Request $request)
    {
        $user = auth()->user();

        return Placement::query()
            ->with(['student.user', 'company', 'semester', 'coordinator'])
            ->visibleTo($user)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('job_title', 'like', "%{$term}%")
                        ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$term}%"))
                        ->orWhereHas('student', function ($s) use ($term) {
                            $s->where('student_no', 'like', "%{$term}%")
                                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$term}%"));
                        });
                });
            });
    }

    /** Data untuk borang: syarikat, semester dibuka, koordinator bagi program pelajar */
    private function formData(Student $student, ?Placement $placement = null): array
    {
        return [
            'companies' => Company::orderBy('name')->get(),
            'semesters' => Semester::where(fn ($q) => $q->where('is_active', true)
                ->when($placement?->semester_id, fn ($w) => $w->orWhere('id', $placement->semester_id)))
                ->orderBy('start_date')->get(),
            'coordinators' => $student->programmeRecord
                ? $student->programmeRecord->coordinators()->orderBy('name')->get()
                : collect(),
        ];
    }

    private function validated(Request $request, Student $student, ?Placement $placement = null): array
    {
        $data = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'semester_id' => ['required', function ($attribute, $value, $fail) use ($placement) {
                $semester = Semester::find($value);

                if (! $semester || (! $semester->is_active && $placement?->semester_id !== $semester->id)) {
                    $fail('Semester yang dipilih tidak tersedia.');
                }
            }],
            'coordinator_id' => [
                'required',
                Rule::exists('coordinator_programme', 'user_id')->where('programme_id', $student->programme_id),
            ],
            'department' => ['nullable', 'string', 'max:120'],
            'job_title' => ['required', 'string', 'max:120'],
            'job_scope' => ['required', 'string', 'max:2000'],
            'supervisor_name' => ['required', 'string', 'max:120'],
            'supervisor_email' => ['required', 'email', 'max:255'],
            'supervisor_phone' => ['required', 'string', 'max:20'],
            'allowance' => ['nullable', 'numeric', 'min:0', 'max:99999'],
        ], [
            'semester_id.required' => 'Sila pilih semester latihan.',
            'coordinator_id.required' => 'Sila pilih koordinator.',
            'coordinator_id.exists' => 'Koordinator yang dipilih tidak menyelia program anda.',
        ]);

        // Tarikh latihan ditetapkan oleh admin melalui semester
        $semester = Semester::findOrFail($data['semester_id']);
        $data['start_date'] = $semester->start_date;
        $data['end_date'] = $semester->end_date;

        return $data;
    }
}
