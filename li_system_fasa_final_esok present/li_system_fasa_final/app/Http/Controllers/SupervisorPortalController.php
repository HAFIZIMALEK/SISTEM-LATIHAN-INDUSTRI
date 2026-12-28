<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureSupervisor;
use App\Mail\InterviewMail;
use App\Models\CompanySupervisor;
use App\Models\Interview;
use App\Models\Logbook;
use App\Models\LogbookImage;
use App\Models\Placement;
use App\Notifications\StudentAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

/**
 * Portal SV syarikat: lihat pelajar di bawah syarikatnya, baca logbook, beri ulasan dan sahkan.
 * Setiap carian bermula daripada $supervisor->placements() supaya pelajar syarikat lain tidak boleh dicapai.
 */
class SupervisorPortalController extends Controller
{
    /** Pautan dalam emel: sahkan tandatangan, buka sesi SV, kemudian buang token daripada URL */
    public function enter(Request $request, int $supervisor, int $version)
    {
        $access = CompanySupervisor::find($supervisor);

        if (! $request->hasValidSignature() || ! $access || ! $access->isActive() || $access->link_version !== $version) {
            return response()->view('supervisor.denied', [], 403);
        }

        $request->session()->regenerate();
        $request->session()->put(EnsureSupervisor::SESSION_KEY, [$access->id, $access->link_version]);
        $access->update(['last_access_at' => now()]);

        return redirect()->route('sv.index');
    }

    public function index(Request $request)
    {
        $placements = $this->supervisor($request)->placements()
            ->with(['student.user', 'student.resume', 'coordinator'])
            ->withCount([
                'logbooks',
                'logbooks as verified_count' => fn ($q) => $q->whereNotNull('sv_verified_at'),
                'logbooks as waiting_count' => fn ($q) => $q->whereNull('sv_verified_at'),
            ])
            ->orderByDesc('waiting_count')->orderBy('start_date')->orderBy('id')
            ->get();

        $interviews = $this->supervisor($request)->interviews()
            ->whereIn('status', Interview::OPEN)
            ->with(['placement.student.user', 'interviewer'])
            ->orderBy('scheduled_at')->get();

        return view('supervisor.index', compact('placements', 'interviews'));
    }

    /** SV mengesahkan masa temu bual atau meminta masa lain */
    public function interview(Request $request, int $interview)
    {
        $interview = $this->supervisor($request)->interviews()->whereIn('status', Interview::OPEN)->findOrFail($interview);
        $back = redirect(route('sv.index').'#interview-'.$interview->id);

        $data = $request->validateWithBag('interview'.$interview->id, [
            'action' => ['required', 'in:confirm,reschedule'],
            'sv_note' => ['nullable', 'required_if:action,reschedule', 'string', 'max:500'],
        ], ['sv_note.required_if' => 'Tulis masa yang sesuai untuk anda.']);

        // Koordinator mungkin telah menukar masa selepas SV membuka halaman ini
        if ($request->input('seen') !== $interview->scheduled_at->format('Y-m-d H:i')) {
            return $back->with('error', 'Koordinator baru sahaja menukar masa temu bual. Semak masa baharu dan jawab semula.');
        }

        $confirmed = $data['action'] === 'confirm';
        $interview->update([
            'status' => $confirmed ? 'confirmed' : 'reschedule',
            'sv_note' => $confirmed ? null : $data['sv_note'],
        ]);

        if ($interview->wasChanged() && $interview->interviewer) {
            try {
                Mail::to($interview->interviewer->email, $interview->interviewer->name)
                    ->send(new InterviewMail($interview, $interview->status));
            } catch (\Throwable $e) {
                report($e); // jawapan tetap tersimpan dan dipaparkan kepada koordinator dalam sistem
            }
        }

        return $back->with('success', $confirmed ? 'Terima kasih, temu bual disahkan.' : 'Permintaan anda dihantar kepada koordinator.');
    }

    public function show(Request $request, int $placement)
    {
        $placement = $this->placement($request, $placement);
        $placement->load(['student.user', 'company', 'semester', 'coordinator']);
        $logbooks = $placement->logbooks()->with('images')->orderBy('week_no')->get();

        $tab = $request->query('tab') === 'maklumat' ? 'maklumat' : 'logbook';
        if ($tab === 'maklumat') {
            $placement->student->load(['resume.projects', 'resume.experiences', 'resume.skills', 'resume.languages', 'resume.educations', 'resume.certificates']);
        }

        return view('supervisor.show', compact('placement', 'logbooks', 'tab'));
    }

    /** Simpan ulasan sahaja (pelajar masih boleh membetulkan) atau sahkan (logbook dikunci) */
    public function review(Request $request, int $placement, int $logbook)
    {
        $logbook = $this->placement($request, $placement)->logbooks()->findOrFail($logbook);
        abort_if($logbook->sv_verified_at !== null, 403, 'Logbook ini telah disahkan.');

        $data = $request->validateWithBag('logbook'.$logbook->id, [
            'action' => ['required', 'in:comment,verify'],
            'sv_comment' => ['nullable', 'required_if:action,comment', 'string', 'max:1000'],
        ], ['sv_comment.required_if' => 'Tulis ulasan dahulu.', 'sv_comment.max' => 'Ulasan terlalu panjang (maksimum 1000 aksara).']);

        $logbook->sv_comment = $data['sv_comment'] ?? null;
        $logbook->sv_name = $this->supervisor($request)->name;
        if ($data['action'] === 'verify') {
            $logbook->sv_verified_at = now();
        }
        $logbook->save();

        if ($logbook->wasChanged(['sv_comment', 'sv_verified_at'])) {
            $logbook->placement->student->user->notify(StudentAlert::logbookReviewedBySupervisor($logbook));
        }

        return redirect(route('sv.show', $logbook->placement_id).'#logbook-'.$logbook->id)
            ->with('success', 'Minggu '.$logbook->week_no.': '.($data['action'] === 'verify' ? 'logbook disahkan.' : 'ulasan disimpan.'));
    }

    public function image(Request $request, LogbookImage $image)
    {
        $this->placement($request, $image->logbook->placement_id);

        $disk = Storage::disk(LogbookImage::DISK);
        abort_unless($disk->exists($image->image_path), 404);

        return response()->file($disk->path($image->image_path), [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function leave(Request $request)
    {
        $request->session()->forget(EnsureSupervisor::SESSION_KEY);
        $request->session()->regenerate();

        return view('supervisor.denied', ['left' => true]);
    }

    private function supervisor(Request $request): CompanySupervisor
    {
        return $request->attributes->get('supervisor');
    }

    private function placement(Request $request, int $id): Placement
    {
        return $this->supervisor($request)->placements()->findOrFail($id);
    }
}
