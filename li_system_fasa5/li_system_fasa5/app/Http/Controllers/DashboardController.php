<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Logbook;
use App\Models\Placement;
use App\Models\Semester;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    /** Bilangan minggu bagi graf mini (sparkline) */
    private const TREND_WEEKS = 8;

    public function index()
    {
        $user = auth()->user();
        $activeSemester = Semester::active()->first();

        if ($user->isStaff()) {
            $placements = Placement::visibleTo($user);
            $students = Student::visibleTo($user);
            $logbooksToVerify = Logbook::where('status', 'submitted')
                ->whereHas('placement', fn ($q) => $q->visibleTo($user));

            $stats = [
                'students' => (clone $students)->count(),
                'companies' => Company::count(),
                'pending' => (clone $placements)->where('status', 'pending')->count(),
                'approved' => (clone $placements)->where('status', 'approved')->count(),
                'rejected' => (clone $placements)->where('status', 'rejected')->count(),
                'logbooks_to_verify' => (clone $logbooksToVerify)->count(),
            ];

            $total = $stats['pending'] + $stats['approved'] + $stats['rejected'];
            $approvalRate = $total > 0 ? (int) round($stats['approved'] / $total * 100) : 0;

            // Graf mini: bilangan rekod baharu setiap minggu (8 minggu terakhir)
            $trends = [
                'students' => $this->weeklyTrend(clone $students),
                'companies' => $this->weeklyTrend(Company::query()),
                'pending' => $this->weeklyTrend((clone $placements)->where('status', 'pending')),
                'logbooks' => $this->weeklyTrend(clone $logbooksToVerify),
            ];

            // Syarikat paling banyak menerima permohonan
            $topCompanies = (clone $placements)
                ->selectRaw('company_id, count(*) as total')
                ->groupBy('company_id')
                ->orderByDesc('total')
                ->limit(7)
                ->with('company:id,name')
                ->get()
                ->map(fn ($row) => ['name' => $row->company?->name ?? '-', 'total' => (int) $row->total]);

            $recent = (clone $placements)->with(['student.user', 'company'])->latest()->take(5)->get();
            $events = $this->upcomingEvents((clone $placements)->with(['student.user', 'company']));

            return view('dashboard', compact('stats', 'recent', 'approvalRate', 'trends', 'topCompanies', 'events', 'activeSemester'));
        }

        $student = $user->student;
        $placements = $student
            ? $student->placements()->with('company')->latest()->get()
            : collect();

        $progress = $student?->resumeProgress();
        $events = $student
            ? $this->upcomingEvents(Placement::where('student_id', $student->id)->with(['student.user', 'company']))
            : collect();

        $announcements = \App\Models\Announcement::with('company')->open()->orderByDesc('is_pinned')->latest()->limit(3)->get();

        return view('dashboard', compact('student', 'placements', 'progress', 'events', 'activeSemester', 'announcements'));
    }

    /** @return array<int,int> */
    private function weeklyTrend(Builder $query): array
    {
        $start = Carbon::now()->startOfWeek()->subWeeks(self::TREND_WEEKS - 1);
        $buckets = array_fill(0, self::TREND_WEEKS, 0);

        $query->where('created_at', '>=', $start)->pluck('created_at')->each(function ($createdAt) use (&$buckets, $start) {
            $i = (int) floor($start->diffInDays(Carbon::parse($createdAt)->startOfDay()) / 7);
            if ($i >= 0 && $i < self::TREND_WEEKS) {
                $buckets[$i]++;
            }
        });

        return $buckets;
    }

    /** Tarikh mula / tamat penempatan yang akan datang (paling hampir dahulu) */
    private function upcomingEvents(Builder $placements)
    {
        $today = Carbon::today();
        $events = collect();

        $placements->where('status', 'approved')
            ->where(fn ($q) => $q->where('start_date', '>=', $today)->orWhere('end_date', '>=', $today))
            ->get()
            ->each(function (Placement $p) use ($events, $today) {
                if ($p->start_date->gte($today)) {
                    $events->push(['date' => $p->start_date, 'title' => 'Mula LI - '.$p->company->name, 'sub' => $p->student->user->name, 'tone' => 'ok']);
                }
                if ($p->end_date->gte($today)) {
                    $events->push(['date' => $p->end_date, 'title' => 'Tamat LI - '.$p->company->name, 'sub' => $p->student->user->name, 'tone' => 'warn']);
                }
            });

        return $events->sortBy('date')->take(3)->values();
    }
}
