<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

/** Admin sistem mencipta dan melihat akaun koordinator LI. */
class CoordinatorController extends Controller
{
    public function index()
    {
        $this->authorize('manageCoordinators', User::class);

        $coordinators = User::where('role', Role::Coordinator->value)->orderBy('name')->paginate(15);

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

        return redirect()->route('admin.coordinators.index')->with('success', 'Akaun koordinator berjaya dicipta.');
    }
}
