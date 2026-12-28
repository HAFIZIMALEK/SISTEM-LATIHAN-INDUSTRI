<?php

namespace App\Http\Controllers;

use App\Models\Programme;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Halaman log masuk turut memuatkan borang daftar (untuk peralihan leret)
        return view('auth.login', ['programmes' => Programme::orderBy('code')->get()]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Emel atau kata laluan tidak betul.'])
            ->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register', ['programmes' => Programme::orderBy('code')->get()]);
    }

    /** Pendaftaran pelajar (akaun + profil pelajar) */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'student_no' => ['required', 'string', 'max:20', 'unique:students,student_no'],
            'ic_no' => ['required', 'string', 'max:20'],
            'programme_id' => ['required', 'exists:programmes,id'],
            'semester' => ['required', 'integer', 'between:1,12'],
            'cgpa' => ['nullable', 'numeric', 'between:0,4'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $programme = Programme::findOrFail($data['programme_id']);

        $user = DB::transaction(function () use ($data, $programme) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'student',
            ]);

            Student::create([
                'user_id' => $user->id,
                'student_no' => $data['student_no'],
                'ic_no' => $data['ic_no'],
                'programme' => $programme->label,
                'programme_id' => $programme->id,
                'semester' => $data['semester'],
                'cgpa' => $data['cgpa'] ?? null,
                'phone' => $data['phone'],
                'address' => $data['address'] ?? null,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berjaya. Selamat datang!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
