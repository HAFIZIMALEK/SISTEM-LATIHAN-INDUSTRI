<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Programme;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Admin mengurus program pengajian dan koordinator yang menyelia setiap program. */
class ProgrammeController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Programme::class);

        $programmes = Programme::withCount('students')->with('coordinators')->orderBy('code')->paginate(15);

        return view('admin.programmes.index', compact('programmes'));
    }

    public function create()
    {
        $this->authorize('create', Programme::class);

        return view('admin.programmes.create', ['coordinators' => $this->coordinators()]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Programme::class);

        $data = $this->validated($request);
        $programme = Programme::create(['code' => $data['code'], 'name' => $data['name']]);
        $programme->coordinators()->sync($data['coordinator_ids'] ?? []);

        return redirect()->route('admin.programmes.index')->with('success', 'Program berjaya ditambah.');
    }

    public function edit(Programme $programme)
    {
        $this->authorize('update', $programme);

        $programme->load('coordinators');

        return view('admin.programmes.edit', ['programme' => $programme, 'coordinators' => $this->coordinators()]);
    }

    public function update(Request $request, Programme $programme)
    {
        $this->authorize('update', $programme);

        $data = $this->validated($request, $programme);
        $programme->update(['code' => $data['code'], 'name' => $data['name']]);
        $programme->coordinators()->sync($data['coordinator_ids'] ?? []);

        return redirect()->route('admin.programmes.index')->with('success', 'Program dikemaskini.');
    }

    public function destroy(Programme $programme)
    {
        $this->authorize('delete', $programme);

        if ($programme->students()->exists()) {
            return back()->with('error', 'Program tidak boleh dipadam kerana ada pelajar berdaftar.');
        }

        $programme->delete();

        return redirect()->route('admin.programmes.index')->with('success', 'Program dipadam.');
    }

    private function coordinators()
    {
        return User::where('role', Role::Coordinator->value)->orderBy('name')->get();
    }

    private function validated(Request $request, ?Programme $programme = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('programmes', 'code')->ignore($programme?->id)],
            'name' => ['required', 'string', 'max:150'],
            'coordinator_ids' => ['nullable', 'array'],
            'coordinator_ids.*' => ['integer', Rule::exists('users', 'id')->where('role', Role::Coordinator->value)],
        ]);
    }
}
