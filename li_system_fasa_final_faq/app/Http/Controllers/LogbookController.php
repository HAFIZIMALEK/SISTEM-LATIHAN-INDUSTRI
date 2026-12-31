<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use App\Models\LogbookImage;
use App\Models\Placement;
use App\Notifications\StudentAlert;
use App\Support\LogbookPdf;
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

        $placement->load(['student.user', 'company.supervisors']);
        $logbooks->each(fn (Logbook $l) => $l->setRelation('placement', $placement));
        $written = $placement->logbooks()->count();

        return view('logbooks.index', compact('placement', 'logbooks', 'written'));
    }

    /** Senarai buku log: kakitangan ikut pelajar yang boleh dilihat; pelajar terus ke buku lognya */
    public function books(Request $request)
    {
        $this->authorize('viewAny', Placement::class);

        $placements = Placement::query()
            ->visibleTo($request->user())
            ->where('status', 'approved')
            ->with(['student.user', 'company'])
            ->withCount([
                'logbooks',
                'logbooks as verified_count' => fn ($q) => $q->where('status', 'verified'),
                'logbooks as ready_count' => fn ($q) => $q->readyForCoordinator(),
                'logbooks as waiting_sv_count' => fn ($q) => $q->waitingForSupervisor(),
            ])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->q.'%';
                $query->where(fn ($w) => $w
                    ->whereHas('company', fn ($c) => $c->where('name', 'like', $term))
                    ->orWhereHas('student', fn ($s) => $s->where('student_no', 'like', $term)
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term))));
            })
            ->when($request->user()->isStaff() && $request->boolean('ready'), fn ($q) => $q->whereHas('logbooks', fn ($l) => $l->readyForCoordinator()))
            ->orderByDesc('start_date')->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        if ($request->user()->isStudent() && $placements->total() === 1) {
            return redirect()->route('placements.logbooks.index', $placements->first());
        }

        return view('logbooks.books', compact('placements'));
    }

    /** Buku log penuh dalam PDF (templat Practical Training Log Book); ?view=1 untuk buka dalam pelayar */
    public function pdf(Request $request, Placement $placement)
    {
        $this->authorize('viewLogbooks', $placement);
        abort_unless($placement->status === 'approved', 403, 'Buku log hanya tersedia selepas penempatan diluluskan.');

        $pdf = LogbookPdf::make($placement);
        $name = 'buku-log-'.$placement->student->student_no.'.pdf';

        return $request->boolean('view') ? $pdf->stream($name) : $pdf->download($name);
    }

    /** Pelajar melengkapkan maklumat pada muka surat 3 buku log */
    public function details(Request $request, Placement $placement)
    {
        $this->authorize('createLogbook', $placement);

        $data = $request->validate([
            'birth_date' => ['required', 'date', 'before:today'],
            'birth_place' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:500'],
            'training_address' => ['required', 'string', 'max:500'],
        ]);

        $placement->update(['training_address' => $data['training_address']]);
        unset($data['training_address']);
        $placement->student->update($data);

        return redirect()->route('placements.logbooks.index', $placement)->with('success', 'Maklumat buku log disimpan.');
    }

    /** Ulasan pejabat (Dean / Course Tutor) pada buku log */
    public function remarks(Request $request, Placement $placement)
    {
        $this->authorize('review', $placement);

        $placement->update($request->validate(['logbook_remarks' => ['nullable', 'string', 'max:600']]));

        return back()->with('success', 'Ulasan buku log disimpan.');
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

        $logbook->delete(); // fail gambar bukti dibuang oleh model

        return redirect()->route('placements.logbooks.index', $placementId)
            ->with('success', 'Logbook dipadam.');
    }

    /** Sajikan gambar bukti: pelajar pemilik dan kakitangan yang menyelia sahaja */
    public function image(LogbookImage $image)
    {
        $this->authorize('viewLogbooks', $image->logbook->placement);

        $disk = Storage::disk(LogbookImage::DISK);
        abort_unless($disk->exists($image->image_path), 404);

        return response()->file($disk->path($image->image_path), [
            'Cache-Control' => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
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
                LogbookImage::DISK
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
