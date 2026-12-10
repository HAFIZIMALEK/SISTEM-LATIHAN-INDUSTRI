<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Logbook;
use App\Models\Placement;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isStaff()) {
            $stats = [
                'students' => Student::visibleTo($user)->count(),
                'companies' => Company::count(),
                'pending' => Placement::visibleTo($user)->where('status', 'pending')->count(),
                'approved' => Placement::visibleTo($user)->where('status', 'approved')->count(),
                'rejected' => Placement::visibleTo($user)->where('status', 'rejected')->count(),
                'logbooks_to_verify' => Logbook::where('status', 'submitted')
                    ->whereHas('placement', fn ($q) => $q->visibleTo($user))->count(),
            ];

            $recent = Placement::visibleTo($user)->with(['student.user', 'company'])->latest()->take(5)->get();

            return view('dashboard', compact('stats', 'recent'));
        }

        $student = $user->student;
        $placements = $student
            ? $student->placements()->with('company')->latest()->get()
            : collect();

        return view('dashboard', compact('student', 'placements'));
    }
}
