<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

/** Pengurusan pelajar (kakitangan: admin & koordinator) */
class StudentController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Student::class);

        $students = Student::query()
            ->visibleTo($request->user())
            ->with('user')
            ->withCount('placements')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->q;
                $query->where(function ($w) use ($q) {
                    $w->where('student_no', 'like', "%{$q}%")
                        ->orWhere('programme', 'like', "%{$q}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('students.index', compact('students'));
    }

    public function show(Student $student)
    {
        $this->authorize('view', $student);

        $student->load(['user', 'placements.company']);

        return view('students.show', compact('student'));
    }

    public function destroy(Student $student)
    {
        $this->authorize('delete', $student);

        // Buang fail sijil disulitkan (cascade pangkalan data tidak mencetuskan event model)
        $student->resume?->certificates->each->delete();

        // Padam akaun pengguna; profil, penempatan & logbook ikut terpadam (cascade)
        $student->user->notifications()->delete();
        $student->user->delete();

        return redirect()->route('students.index')->with('success', 'Pelajar dipadam.');
    }
}
