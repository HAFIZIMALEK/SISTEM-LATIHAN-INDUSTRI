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
        $this->authorize('viewLogbooks', $placement);
        $logbooks = $placement->logbooks()->orderBy('week_no')->paginate(15);
        $placement->load(['student.user', 'company']);

        return view('logbooks.index', compact('placement', 'logbooks'));
    }

    public function create(Placement $placement)
    {
        $this->authorize('createLogbook', $placement);

        $nextWeek = (int) $placement->logbooks()->max('week_no') + 1;

        return view('logbooks.create', compact('placement', 'nextWeek'));
    }

    public function store(Request $request, Placement $placement)
    {
        $this->authorize('createLogbook', $placement);

        $data = $this->validated($request, $placement);
        $placement->logbooks()->create($data + ['status' => 'submitted']);

        return redirect()->route('placements.logbooks.index', $placement)
            ->with('success', 'Logbook berjaya disimpan.');
    }

    public function edit(Logbook $logbook)
    {
        $this->authorize('update', $logbook);
        $placement = $logbook->placement;

        return view('logbooks.edit', compact('logbook', 'placement'));
    }

    public function update(Request $request, Logbook $logbook)
    {
        $this->authorize('update', $logbook);

        $logbook->update($this->validated($request, $logbook->placement, $logbook));

        return redirect()->route('placements.logbooks.index', $logbook->placement_id)
            ->with('success', 'Logbook dikemaskini.');
    }

    public function destroy(Logbook $logbook)
    {
        $this->authorize('delete', $logbook);
        $placementId = $logbook->placement_id;
        $logbook->delete();

        return redirect()->route('placements.logbooks.index', $placementId)
            ->with('success', 'Logbook dipadam.');
    }

    /** Koordinator mengesahkan logbook dan memberi komen */
    public function verify(Request $request, Logbook $logbook)
    {
        $this->authorize('verify', $logbook);

        $data = $request->validate([
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $logbook->update(['status' => 'verified', 'comment' => $data['comment'] ?? null]);

        return back()->with('success', 'Logbook disahkan.');
    }

    // ---------------------------------------------------------------- helpers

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
