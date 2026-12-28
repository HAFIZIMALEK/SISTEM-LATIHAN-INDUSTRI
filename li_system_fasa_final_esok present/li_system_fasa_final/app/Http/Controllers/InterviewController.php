<?php

namespace App\Http\Controllers;

use App\Mail\InterviewMail;
use App\Models\CompanySupervisor;
use App\Models\Interview;
use App\Models\Placement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Kakitangan menetapkan temu bual dengan SV syarikat dan merekod hasilnya. */
class InterviewController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Interview::class);

        $status = array_key_exists((string) $request->status, Interview::STATUSES) ? $request->status : null;
        $interviews = Interview::visibleTo($request->user())
            ->with(['placement.student.user', 'placement.company', 'placement.coordinator', 'supervisor'])
            ->when($status, fn ($q) => $q->where('status', $status))
            // Yang masih terbuka dahulu (paling awal di atas), kemudian rekod lama
            ->orderByRaw("case when status in ('proposed','confirmed','reschedule') then 0 else 1 end")
            ->orderByRaw("case when status in ('proposed','confirmed','reschedule') then scheduled_at end")
            ->orderByDesc('scheduled_at')
            ->paginate(10)->withQueryString();

        return view('interviews.index', compact('interviews', 'status'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', Interview::class);

        return view('interviews.create', [
            'options' => $this->options($request),
            'preselect' => $request->integer('placement') ?: null,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Interview::class);
        $request->validate(['pair' => ['required', 'string']], ['pair.required' => 'Pilih pelajar dan SV.']);

        // Hanya pasangan pelajar-SV yang ditawarkan kepada pengguna ini diterima
        $pair = $this->options($request)->flatten(1)->firstWhere('value', $request->pair)
            ?? throw ValidationException::withMessages(['pair' => 'Pelajar atau SV yang dipilih tidak tersedia.']);

        $interview = Interview::create($this->schedule($request) + [
            'placement_id' => $pair['placement_id'],
            'company_supervisor_id' => $pair['supervisor_id'],
            'user_id' => $request->user()->id,
        ]);

        return $this->notifySupervisor($interview, 'invited', 'Temu bual ditetapkan dan jemputan dihantar kepada SV.');
    }

    public function show(Interview $interview)
    {
        $this->authorize('view', $interview);
        $interview->load(['placement.student.user', 'placement.company', 'placement.coordinator', 'supervisor.company', 'interviewer']);

        return view('interviews.show', compact('interview'));
    }

    /** Ubah masa / cara: SV perlu mengesahkan semula */
    public function update(Request $request, Interview $interview)
    {
        $this->authorize('update', $interview);
        abort_unless($interview->isOpen(), 403, 'Temu bual ini telah ditutup.');

        if (! $interview->supervisor->isActive()) {
            return back()->with('error', 'Akses portal SV ini tidak aktif. Aktifkan semula di halaman syarikat dahulu.');
        }

        $interview->update($this->schedule($request) + ['status' => 'proposed', 'sv_note' => null]);

        return $this->notifySupervisor($interview, 'changed', 'Temu bual dikemas kini dan SV diminta mengesahkan semula.');
    }

    public function cancel(Interview $interview)
    {
        $this->authorize('update', $interview);
        abort_unless($interview->isOpen(), 403, 'Temu bual ini telah ditutup.');
        $interview->update(['status' => 'cancelled']);

        return $this->notifySupervisor($interview, 'cancelled', 'Temu bual dibatalkan dan SV dimaklumkan.');
    }

    /** Simpan rekod temu bual (draf), atau simpan dan tandakan selesai */
    public function record(Request $request, Interview $interview)
    {
        $this->authorize('update', $interview);
        abort_if($interview->status === 'cancelled', 403, 'Temu bual ini telah dibatalkan.');

        $finish = $request->input('action') === 'finish' || $interview->status === 'done';
        $data = $request->validate([
            'ratings' => ['nullable', 'array:'.implode(',', array_keys(Interview::RATINGS))],
            'ratings.*' => ['nullable', 'integer', 'between:1,5'],
            ...collect(Interview::RATINGS)->mapWithKeys(fn ($l, $k) => ["ratings.$k" => [$finish ? 'required' : 'nullable', 'integer', 'between:1,5']]),
            'answers' => ['nullable', 'array:'.implode(',', array_keys(Interview::QUESTIONS))],
            'answers.*' => ['nullable', 'string', 'max:2000'],
            'summary' => [$finish ? 'required' : 'nullable', 'string', 'max:2000'],
        ], [
            'ratings.*.required' => 'Beri penilaian untuk perkara ini.',
            'summary.required' => 'Tulis rumusan sebelum menandakan selesai.',
        ]);

        $interview->fill([
            'ratings' => array_map('intval', array_filter($data['ratings'] ?? [])),
            'answers' => array_filter($data['answers'] ?? [], 'filled'),
            'summary' => $data['summary'] ?? null,
        ]);
        if ($finish && $interview->status !== 'done') {
            $interview->fill(['status' => 'done', 'completed_at' => now()]);
        }
        $interview->save();

        return redirect()->route('interviews.show', $interview)
            ->with('success', $finish ? 'Rekod temu bual disimpan dan ditandakan selesai.' : 'Draf rekod disimpan.');
    }

    // ---------------------------------------------------------------- helpers

    private function schedule(Request $request): array
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i'],
            'mode' => ['required', Rule::in(array_keys(Interview::MODES))],
            'location' => ['required', 'string', 'max:500', ...($request->mode === 'online' ? ['url:http,https'] : [])],
            'agenda' => ['nullable', 'string', 'max:1000'],
        ], [
            'date.after_or_equal' => 'Pilih tarikh hari ini atau selepasnya.',
            'location.url' => 'Masukkan pautan mesyuarat penuh, cth. https://meet.google.com/...',
        ], ['date' => 'tarikh', 'time' => 'masa', 'mode' => 'cara', 'location' => 'pautan / telefon / tempat']);

        return [
            'scheduled_at' => $data['date'].' '.$data['time'].':00',
            'mode' => $data['mode'],
            'location' => $data['location'],
            'agenda' => $data['agenda'] ?? null,
        ];
    }

    /** Pasangan pelajar + SV berakses aktif, dikumpulkan mengikut syarikat */
    private function options(Request $request)
    {
        $supervisors = CompanySupervisor::where('expires_at', '>', now())->orderBy('name')->get()->groupBy('company_id');

        return Placement::visibleTo($request->user())
            ->where('status', 'approved')
            ->whereIn('company_id', $supervisors->keys())
            ->whereDate('end_date', '>=', today()->subDays(CompanySupervisor::GRACE_DAYS))
            ->with(['student.user', 'company'])->get()
            ->sortBy('student.user.name')
            ->groupBy('company.name')->sortKeys()
            ->map(fn ($placements) => $placements->flatMap(fn ($p) => $supervisors[$p->company_id]->map(fn ($s) => [
                'value' => $p->id.'-'.$s->id,
                'placement_id' => $p->id,
                'supervisor_id' => $s->id,
                'label' => $p->student->user->name.' ('.$p->student->student_no.') - SV: '.$s->name,
            ]))->values());
    }

    private function notifySupervisor(Interview $interview, string $event, string $success)
    {
        $redirect = redirect()->route('interviews.show', $interview);

        try {
            Mail::to($interview->supervisor->email, $interview->supervisor->name)->send(new InterviewMail($interview, $event));
        } catch (\Throwable $e) {
            report($e);

            return $redirect->with('error', 'Temu bual disimpan tetapi emel kepada SV gagal dihantar. Sila hubungi SV sendiri atau semak tetapan MAIL_*.');
        }

        return $redirect->with('success', $success);
    }
}
