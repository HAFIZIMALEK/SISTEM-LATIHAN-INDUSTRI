<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Placement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

/**
 * Borang Permohonan Penempatan LI.
 * Pelajar: Create / Read / Update / Delete permohonan sendiri (selagi pending).
 * Koordinator: Read semua, semak (lulus/tolak) dan padam.
 */
class PlacementController extends Controller
{
    public function index(Request $request)
    {
        $placements = $this->filteredQuery($request)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('placements.index', compact('placements'));
    }

    public function create()
    {
        $this->requireStudentProfile();
        $companies = Company::orderBy('name')->get();

        return view('placements.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $student = $this->requireStudentProfile();

        $data = $this->validated($request);
        $data['status'] = 'pending';

        $placement = $student->placements()->create($data);

        return redirect()->route('placements.show', $placement)
            ->with('success', 'Permohonan penempatan LI berjaya dihantar.');
    }

    public function show(Placement $placement)
    {
        $this->authorizeView($placement);
        $placement->load(['student.user', 'company', 'logbooks']);

        return view('placements.show', compact('placement'));
    }

    public function edit(Placement $placement)
    {
        $this->authorizeOwnerPending($placement);
        $companies = Company::orderBy('name')->get();

        return view('placements.edit', compact('placement', 'companies'));
    }

    public function update(Request $request, Placement $placement)
    {
        $this->authorizeOwnerPending($placement);
        $placement->update($this->validated($request));

        return redirect()->route('placements.show', $placement)
            ->with('success', 'Permohonan berjaya dikemaskini.');
    }

    public function destroy(Placement $placement)
    {
        $user = auth()->user();

        if (! $user->isAdmin()) {
            $this->authorizeOwnerPending($placement);
        }

        $placement->delete();

        return redirect()->route('placements.index')->with('success', 'Permohonan dipadam.');
    }

    /** Koordinator meluluskan / menolak permohonan */
    public function review(Request $request, Placement $placement)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $placement->update($data);

        return back()->with('success', 'Status permohonan dikemaskini.');
    }

    /** Eksport senarai penempatan (ikut penapis semasa) ke PDF */
    public function exportList(Request $request)
    {
        $placements = $this->filteredQuery($request)->latest()->get();

        $pdf = Pdf::loadView('placements.pdf-list', [
            'placements' => $placements,
            'generatedAt' => now(),
            'filters' => $request->only(['q', 'status']),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('senarai-penempatan-li-'.now()->format('Ymd').'.pdf');
    }

    /** Eksport satu borang permohonan ke PDF */
    public function exportOne(Placement $placement)
    {
        $this->authorizeView($placement);
        $placement->load(['student.user', 'company']);

        return Pdf::loadView('placements.pdf-one', compact('placement'))
            ->setPaper('a4')
            ->download('borang-li-'.$placement->student->student_no.'.pdf');
    }

    // ---------------------------------------------------------------- helpers

    private function filteredQuery(Request $request)
    {
        $user = auth()->user();

        return Placement::query()
            ->with(['student.user', 'company'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('student_id', optional($user->student)->id))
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

    private function requireStudentProfile()
    {
        $student = auth()->user()->student;
        abort_unless($student, 403, 'Hanya pelajar boleh membuat permohonan.');

        return $student;
    }

    private function authorizeView(Placement $placement): void
    {
        $user = auth()->user();
        abort_unless(
            $user->isAdmin() || $placement->student_id === optional($user->student)->id,
            403
        );
    }

    private function authorizeOwnerPending(Placement $placement): void
    {
        $user = auth()->user();
        abort_unless($placement->student_id === optional($user->student)->id, 403);
        abort_unless($placement->status === 'pending', 403, 'Permohonan yang telah disemak tidak boleh diubah.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'department' => ['nullable', 'string', 'max:120'],
            'job_title' => ['required', 'string', 'max:120'],
            'job_scope' => ['required', 'string', 'max:2000'],
            'supervisor_name' => ['required', 'string', 'max:120'],
            'supervisor_email' => ['required', 'email', 'max:255'],
            'supervisor_phone' => ['required', 'string', 'max:20'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'allowance' => ['nullable', 'numeric', 'min:0', 'max:99999'],
        ]);
    }
}
