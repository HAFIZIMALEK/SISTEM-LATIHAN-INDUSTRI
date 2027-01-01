<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use App\Models\LogbookImage;
use App\Models\Placement;
use App\Notifications\StudentAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Logbook mingguan LI.
 */
class LogbookController extends Controller
{
    public function index(Placement $placement)
    {
        $this->authorize('viewLogbooks', $placement);

        $logbooks = $placement->logbooks()
            ->with('images')
            ->orderBy('week_no')
            ->paginate(Logbook::PER_PAGE);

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

    // Validate logbook details first
    $data = $this->validated($request, $placement);

    // Validate uploaded images before saving anything
    $this->validateImages($request);

    // Save logbook
    $logbook = $placement->logbooks()->create(
        $data + ['status' => 'submitted']
    );

    // Save uploaded evidence images
    $this->storeImages($request, $logbook);

    return redirect()->route('placements.logbooks.index', $placement)
        ->with('success', 'Logbook berjaya disimpan.');
}

    public function edit(Logbook $logbook)
    {
        $this->authorize('update', $logbook);

        $placement = $logbook->placement;
        $logbook->load('images');

        return view('logbooks.edit', compact('logbook', 'placement'));
    }

   public function update(Request $request, Logbook $logbook)
{
    $this->authorize('update', $logbook);

    // Validate logbook details first
    $data = $this->validated(
        $request,
        $logbook->placement,
        $logbook
    );

    // Validate uploaded images before updating anything
    $this->validateImages($request);

    // Update logbook details
    $logbook->update($data);

    // Store any newly uploaded evidence images
    $this->storeImages($request, $logbook);

    return redirect()->route(
        'placements.logbooks.index',
        $logbook->placement_id
    )->with('success', 'Logbook dikemaskini.');
}

    public function destroy(Logbook $logbook)
    {
        $this->authorize('delete', $logbook);

        $placementId = $logbook->placement_id;

        foreach ($logbook->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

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

        $logbook->update([
            'status' => 'verified',
            'comment' => $data['comment'] ?? null,
        ]);

        if ($logbook->wasChanged(['status', 'comment'])) {
            $logbook->placement->student->user->notify(StudentAlert::logbookVerified($logbook));
        }

        return back()->with('success', 'Logbook disahkan.');
    }

    // Validate optional evidence images
private function validateImages(Request $request): void
{
    $request->validate([
        'images' => ['nullable', 'array'],
        'images.*' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png',
            'max:5120',
        ],
    ]);
}

// Store multiple optional evidence images
private function storeImages(Request $request, Logbook $logbook): void
{
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $file) {
            $path = $file->store(
                'logbook-evidence/' . $logbook->id,
                'public'
            );

            $logbook->images()->create([
                'image_path' => $path,
            ]);
        }
    }
}
    private function validated(
        Request $request,
        Placement $placement,
        ?Logbook $logbook = null
    ): array {
        return $request->validate([
            'week_no' => [
                'required',
                'integer',
                'min:1',
                'max:' . max($placement->total_weeks, 1),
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
