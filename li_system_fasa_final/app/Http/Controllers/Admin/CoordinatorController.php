<?php 

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CoordinatorController extends Controller
{
    public function index()
    {
        $this->authorize('manageCoordinators', User::class);

        $coordinators = User::where('role', Role::Coordinator->value)
            ->orderBy('name')
            ->paginate(15);

        return view('admin.coordinators.index', compact('coordinators'));
    }

    public function create()
    {
        $this->authorize('manageCoordinators', User::class);

        return view('admin.coordinators.create');
    }

    public function store(Request $request)
    {
        $this->authorize('manageCoordinators', User::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create($data + ['role' => Role::Coordinator->value]);

        return redirect()->route('admin.coordinators.index')
            ->with('success', 'Akaun koordinator berjaya dicipta.');
    }

    // Show edit coordinator form
    public function edit(User $coordinator)
    {
        $this->authorize('manageCoordinators', User::class);

        abort_unless(
            $coordinator->role === Role::Coordinator->value,
            404
        );

        return view('admin.coordinators.edit', compact('coordinator'));
    }

    // Update coordinator information
    public function update(Request $request, User $coordinator)
    {
        $this->authorize('manageCoordinators', User::class);

        abort_unless(
            $coordinator->role === Role::Coordinator->value,
            404
        );

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($coordinator->id),
            ],
        ]);

        $coordinator->update($data);

        return redirect()->route('admin.coordinators.index')
            ->with('success', 'Maklumat koordinator berjaya dikemaskini.');
    }

    // Delete coordinator account
    public function destroy(User $coordinator)
    {
        $this->authorize('manageCoordinators', User::class);

        abort_unless(
            $coordinator->role === Role::Coordinator->value,
            404
        );

        if ($coordinator->id === auth()->id()) {
            return redirect()->route('admin.coordinators.index')
                ->with('error', 'Anda tidak boleh memadam akaun sendiri.');
        }

        $coordinator->delete();

        return redirect()->route('admin.coordinators.index')
            ->with('success', 'Akaun koordinator berjaya dipadam.');
    }
}
