<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Admin mengurus semester latihan industri dan tarikh mula/tamat. */
class SemesterController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Semester::class);

        $semesters = Semester::withCount('placements')->orderByDesc('start_date')->paginate(15);

        return view('admin.semesters.index', compact('semesters'));
    }

    public function create()
    {
        $this->authorize('create', Semester::class);

        return view('admin.semesters.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Semester::class);

        Semester::create($this->validated($request));

        return redirect()->route('admin.semesters.index')->with('success', 'Semester berjaya ditambah.');
    }

    public function edit(Semester $semester)
    {
        $this->authorize('update', $semester);

        return view('admin.semesters.edit', compact('semester'));
    }

    public function update(Request $request, Semester $semester)
    {
        $this->authorize('update', $semester);

        $semester->update($this->validated($request, $semester));

        return redirect()->route('admin.semesters.index')->with('success', 'Semester dikemaskini.');
    }

    public function destroy(Semester $semester)
    {
        $this->authorize('delete', $semester);

        if ($semester->placements()->exists()) {
            return back()->with('error', 'Semester tidak boleh dipadam kerana sudah digunakan oleh permohonan. Nyahaktifkan sahaja.');
        }

        $semester->delete();

        return redirect()->route('admin.semesters.index')->with('success', 'Semester dipadam.');
    }

    private function validated(Request $request, ?Semester $semester = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('semesters', 'name')->ignore($semester?->id)],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
