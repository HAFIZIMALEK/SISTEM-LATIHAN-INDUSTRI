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

        if ($user->isAdmin()) {
            $stats = [
                'students' => Student::count(),
                'companies' => Company::count(),
                'pending' => Placement::where('status', 'pending')->count(),
                'approved' => Placement::where('status', 'approved')->count(),
                'rejected' => Placement::where('status', 'rejected')->count(),
                'logbooks_to_verify' => Logbook::where('status', 'submitted')->count(),
            ];

            $recent = Placement::with(['student.user', 'company'])->latest()->take(5)->get();

            return view('dashboard', compact('stats', 'recent'));
        }

        $student = $user->student;
        $placements = $student
            ? $student->placements()->with('company')->latest()->get()
            : collect();

        return view('dashboard', compact('student', 'placements'));
    }
}
