<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Logbook;
use App\Models\Placement;
use App\Models\Programme;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/** Dashboard pelaporan & statistik LI (admin sahaja; laluan dilindungi middleware role:admin). */
class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index', $this->data());
    }

    /** Eksport ringkasan statistik ke CSV (boleh dibuka dalam Excel). */
    public function csv()
    {
        $d = $this->data();

        return response()->streamDownload(function () use ($d) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel baca UTF-8
            fputcsv($out, ['Laporan Statistik LI', now()->format('d/m/Y H:i')]);
            fputcsv($out, []);
            fputcsv($out, ['Ringkasan']);
            foreach ($d['summary'] as $k => $v) {
                fputcsv($out, [$k, $v]);
            }
            fputcsv($out, []);
            fputcsv($out, ['Program', 'Pelajar', 'Diluluskan', 'Menunggu', 'Ditolak', 'Belum memohon']);
            foreach ($d['byProgramme'] as $r) {
                fputcsv($out, [$r['label'], $r['students'], $r['approved'], $r['pending'], $r['rejected'], $r['none']]);
            }
            fputcsv($out, []);
            fputcsv($out, ['Semester', 'Jumlah', 'Diluluskan', 'Menunggu', 'Ditolak']);
            foreach ($d['bySemester'] as $r) {
                fputcsv($out, [$r['name'], $r['total'], $r['approved'], $r['pending'], $r['rejected']]);
            }
            fputcsv($out, []);
            fputcsv($out, ['Syarikat', 'Permohonan', 'Diluluskan']);
            foreach ($d['topCompanies'] as $r) {
                fputcsv($out, [$r['name'], $r['total'], $r['approved']]);
            }
            fclose($out);
        }, 'laporan-li-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function data(): array
    {
        $countBy = fn (string $status) => Placement::where('status', $status)->count();

        $totalStudents = Student::count();
        $placed = Placement::where('status', 'approved')->distinct('student_id')->count('student_id');
        $applied = Placement::distinct('student_id')->count('student_id');

        $summary = [
            'Jumlah pelajar' => $totalStudents,
            'Pelajar telah memohon' => $applied,
            'Pelajar diluluskan (ditempatkan)' => $placed,
            'Kadar penempatan (%)' => $totalStudents ? round($placed / $totalStudents * 100, 1) : 0,
            'Syarikat' => Company::count(),
            'Koordinator' => User::where('role', 'coordinator')->count(),
            'Permohonan menunggu' => $countBy('pending'),
            'Permohonan ditolak' => $countBy('rejected'),
            'Logbook dihantar' => Logbook::count(),
            'Logbook disahkan' => Logbook::where('status', 'verified')->count(),
        ];

        $status = [
            'approved' => $countBy('approved'),
            'pending' => $countBy('pending'),
            'rejected' => $countBy('rejected'),
        ];

        // Statistik mengikut program: pelajar & status permohonan terkini setiap pelajar
        $latest = Placement::select('student_id', DB::raw('max(id) as pid'))->groupBy('student_id')->pluck('pid', 'student_id');
        $statusByStudent = Placement::whereIn('id', $latest->values())->pluck('status', 'student_id');
        $byProgramme = Programme::orderBy('code')->get()->map(function (Programme $p) use ($statusByStudent) {
            $ids = $p->students()->pluck('id');
            $st = $ids->map(fn ($id) => $statusByStudent[$id] ?? 'none')->countBy();

            return [
                'label' => $p->code.' - '.$p->name,
                'students' => $ids->count(),
                'approved' => $st['approved'] ?? 0,
                'pending' => $st['pending'] ?? 0,
                'rejected' => $st['rejected'] ?? 0,
                'none' => $st['none'] ?? 0,
            ];
        })->all();

        $bySemester = Semester::withCount([
            'placements as total',
            'placements as approved' => fn ($q) => $q->where('status', 'approved'),
            'placements as pending' => fn ($q) => $q->where('status', 'pending'),
            'placements as rejected' => fn ($q) => $q->where('status', 'rejected'),
        ])->orderByDesc('start_date')->get()->map(fn ($s) => $s->only(['name', 'total', 'approved', 'pending', 'rejected']))->all();

        $topCompanies = Company::withCount([
            'placements as total',
            'placements as approved' => fn ($q) => $q->where('status', 'approved'),
        ])->orderByDesc('total')->orderBy('name')->limit(8)->get()
            ->filter(fn ($c) => $c->total > 0)
            ->map(fn ($c) => ['name' => $c->name, 'total' => (int) $c->total, 'approved' => (int) $c->approved])->values()->all();

        // Permohonan 12 bulan terakhir
        $months = collect(range(11, 0))->map(fn ($i) => Carbon::now()->startOfMonth()->subMonths($i));
        $perMonth = Placement::where('created_at', '>=', $months->first())->pluck('created_at')
            ->countBy(fn ($d) => Carbon::parse($d)->format('Y-m'));
        $monthly = $months->map(fn ($m) => ['label' => $m->format('M'), 'value' => $perMonth[$m->format('Y-m')] ?? 0])->all();

        // Beban kerja koordinator
        $coordinators = User::where('role', 'coordinator')->withCount([
            'coordinatedPlacements as pending' => fn ($q) => $q->where('status', 'pending'),
            'coordinatedPlacements as approved' => fn ($q) => $q->where('status', 'approved'),
        ])->orderBy('name')->get()->map(fn ($u) => ['name' => $u->name, 'pending' => $u->pending, 'approved' => $u->approved])->all();

        // Logbook: pelajar diluluskan yang belum menghantar sebarang logbook
        $approvedWithoutLogbook = Placement::where('status', 'approved')->doesntHave('logbooks')->count();

        return compact('summary', 'status', 'byProgramme', 'bySemester', 'topCompanies', 'monthly', 'coordinators', 'approvedWithoutLogbook');
    }
}
