<?php

namespace App\Http\Controllers;

use App\Mail\SupervisorAccessMail;
use App\Models\Company;
use App\Models\CompanySupervisor;
use App\Models\Interview;
use App\Models\Placement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/** Kakitangan memberi, menghantar semula dan membatalkan akses portal SV syarikat. */
class CompanySupervisorController extends Controller
{
    /** Senarai mengikut pelajar: cari pelajar dan urus akses SV tanpa membuka halaman syarikat */
    public function index(Request $request)
    {
        $this->authorize('viewAny', \App\Models\Student::class);

        $filter = in_array($request->status, ['ada', 'tiada'], true) ? $request->status : null;
        $base = Placement::visibleTo($request->user())->supervisable();

        $placements = (clone $base)
            ->with(['student.user', 'company.supervisors'])
            ->when($filter, fn ($q) => $q->hasActiveSupervisor($filter === 'ada'))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->q.'%';
                $query->where(fn ($w) => $w
                    ->where('supervisor_name', 'like', $term)
                    ->orWhereHas('company', fn ($c) => $c->where('name', 'like', $term)
                        ->orWhereHas('supervisors', fn ($s) => $s->where('name', 'like', $term)))
                    ->orWhereHas('student', fn ($s) => $s->where('student_no', 'like', $term)
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term))));
            })
            ->orderByDesc('start_date')->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('supervisor-access.index', [
            'placements' => $placements,
            'filter' => $filter,
            'missing' => (clone $base)->hasActiveSupervisor(false)->count(),
        ]);
    }

    public function store(Request $request, Company $company)
    {
        $this->authorize('update', $company);
        $request->merge(['sv_email' => Str::lower(trim((string) $request->sv_email))]);

        $data = $request->validate([
            'sv_name' => ['required', 'string', 'max:120'],
            'sv_email' => ['required', 'email', 'max:255', function ($attribute, $value, $fail) {
                // Elak pelajar mengesahkan logbook sendiri
                if (User::where('email', $value)->where('role', 'student')->exists()) {
                    $fail('Emel ini milik akaun pelajar. Gunakan emel rasmi SV syarikat.');
                }
            }],
        ], [], ['sv_name' => 'nama SV', 'sv_email' => 'emel SV']);

        $supervisor = CompanySupervisor::withTrashed()->firstOrNew(['company_id' => $company->id, 'email' => $data['sv_email']]);
        $supervisor->deleted_at = null; // SV yang pernah dibuang boleh ditambah semula
        $supervisor->name = $data['sv_name'];

        return $this->grantAndSend($supervisor);
    }

    public function send(Company $company, CompanySupervisor $supervisor)
    {
        $this->authorize('update', $company);

        return $this->grantAndSend($supervisor);
    }

    public function revoke(Company $company, CompanySupervisor $supervisor)
    {
        $this->authorize('update', $company);
        $supervisor->revoke();

        return back()->with('success', 'Akses '.$supervisor->name.' dibatalkan. Pautan lama tidak lagi berfungsi.');
    }

    /** Buang SV yang sudah tidak aktif daripada senarai */
    public function destroy(Company $company, CompanySupervisor $supervisor)
    {
        $this->authorize('update', $company);

        if ($supervisor->isActive()) {
            return back()->with('error', 'Batalkan akses '.$supervisor->name.' dahulu sebelum membuangnya.');
        }
        if ($supervisor->interviews()->whereIn('status', Interview::OPEN)->exists()) {
            return back()->with('error', $supervisor->name.' masih ada temu bual yang belum selesai. Selesaikan atau batalkan temu bual itu dahulu.');
        }

        $supervisor->remove();

        return back()->with('success', $supervisor->name.' dibuang daripada senarai SV.');
    }

    private function grantAndSend(CompanySupervisor $supervisor)
    {
        $supervisor->grant();

        try {
            Mail::to($supervisor->email, $supervisor->name)->send(new SupervisorAccessMail($supervisor));
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Akses '.$supervisor->name.' telah dibuka tetapi emel gagal dihantar. Semak tetapan MAIL_* atau salin pautan di bawah.');
        }

        return back()->with('success', 'Pautan portal dihantar kepada '.$supervisor->name.' ('.$supervisor->email.').');
    }
}
