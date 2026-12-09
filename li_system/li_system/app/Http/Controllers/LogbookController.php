<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use App\Models\Placement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Logbook mingguan LI (hanya untuk penempatan yang telah diluluskan).
 * Pelajar: tambah / kemaskini / padam (selagi belum disahkan).
 * Koordinator: lihat dan sahkan + komen.
 */
class LogbookController extends Controller
{
    public function index(Placement $placement)
    {
        $this->authorizeView($placement);
        $logbooks = $placement->logbooks()->orderBy('week_no')->paginate(15);
        $placement->load(['student.user', 'company']);

        return view('logbooks.index', compact('placement', 'logbooks'));
    }

    public function create(Placement $placement)
    {
        $this->authorizeOwnerApproved($placement);

        $nextWeek = (int) $placement->logbooks()->max('week_no') + 1;

        return view('logbooks.create', compact('placement', 'nextWeek'));
    }

    public function store(Request $request, Placement $placement)
    {
        $this->authorizeOwnerApproved($placement);

        $data = $this->validated($request, $placement);
        $placement->logbooks()->create($data + ['status' => 'submitted']);

        return redirect()->route('placements.logbooks.index', $placement)
            ->with('success', 'Logbook berjaya disimpan.');
    }

    public function edit(Logbook $logbook)
    {
        $this->authorizeOwnerEditable($logbook);
        $placement = $logbook->placement;

        return view('logbooks.edit', compact('logbook', 'placement'));
    }

    public function update(Request $request, Logbook $logbook)
    {
        $this->authorizeOwnerEditable($logbook);

        $logbook->update($this->validated($request, $logbook->placement, $logbook));

        return redirect()->route('placements.logbooks.index', $logbook->placement_id)
            ->with('success', 'Logbook dikemaskini.');
    }

    public function destroy(Logbook $logbook)
    {
        $this->authorizeOwnerEditable($logbook);
        $placementId = $logbook->placement_id;
        $logbook->delete();

        return redirect()->route('placements.logbooks.index', $placementId)
            ->with('success', 'Logbook dipadam.');
    }

    /** Koordinator mengesahkan logbook dan memberi komen */
    public function verify(Request $request, Logbook $logbook)
    {
        $data = $request->validate([
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $logbook->update(['status' => 'verified', 'comment' => $data['comment'] ?? null]);

        return back()->with('success', 'Logbook disahkan.');
    }

    // ---------------------------------------------------------------- helpers

    private function authorizeView(Placement $placement): void
    {
        $user = auth()->user();
        abort_unless(
            $user->isAdmin() || $placement->student_id === optional($user->student)->id,
            403
        );
    }

    private function authorizeOwnerApproved(Placement $placement): void
    {
        abort_unless($placement->student_id === optional(auth()->user()->student)->id, 403);
        abort_unless($placement->status === 'approved', 403, 'Logbook hanya boleh diisi selepas penempatan diluluskan.');
    }

    private function authorizeOwnerEditable(Logbook $logbook): void
    {
        $this->authorizeOwnerApproved($logbook->placement);
        abort_unless($logbook->status === 'submitted', 403, 'Logbook yang telah disahkan tidak boleh diubah.');
    }

    private function validated(Request $request, Placement $placement, ?Logbook $logbook = null): array
    {
        return $request->validate([
            'week_no' => [
                'required', 'integer', 'min:1', 'max:'.max($placement->total_weeks, 1),
                Rule::unique('logbooks')
                    ->where('placement_id', $placement->id)
                    ->ignore($logbook?->id),
            ],
            'week_start' => ['required', 'date'],
            'week_end' => ['required', 'date', 'after_or_equal:week_start'],
            'activities' => ['required', 'string', 'max:3000'],
            'learning_outcome' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
