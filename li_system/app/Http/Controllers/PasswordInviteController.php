<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;

/** Pelajar menetapkan kata laluan melalui pautan dalam emel. */
class PasswordInviteController extends Controller
{
    public function show(Request $request, string $token)
    {
        return view('auth.invite', ['token' => $token, 'email' => (string) $request->query('email')]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ], [
            'password.confirmed' => 'Kedua-dua kata laluan tidak sama.',
            'password.min' => 'Kata laluan mesti sekurang-kurangnya 8 aksara.',
        ]);

        // Hanya akaun pelajar boleh ditetapkan melalui pautan ini
        $status = Password::broker('invites')->reset($data + ['role' => 'student'], function ($user, $password) {
            $user->forceFill(['password' => $password, 'remember_token' => null, 'email_verified_at' => $user->email_verified_at ?? now()])->save();
        });

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['password' => 'Pautan ini tidak sah atau sudah tamat tempoh. Minta koordinator menghantarnya semula.']);
        }

        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('login')->with('success', 'Kata laluan disimpan. Sila log masuk.');
    }
}
