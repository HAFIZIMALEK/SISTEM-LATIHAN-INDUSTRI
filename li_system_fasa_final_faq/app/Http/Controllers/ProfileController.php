<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

/** Profil sendiri: maklumat peribadi, gambar profil (pfp) dan kata laluan. */
class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user()->load('student');

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_avatar' => ['nullable', 'boolean'],
        ];
        if ($user->isStudent() && $user->student) {
            $rules['address'] = ['nullable', 'string', 'max:500'];
            // students.phone wajib diisi dan dihadkan 20 aksara (digunakan pada surat LI)
            $rules['phone'] = ['required', 'string', 'max:20'];
        }
        $data = $request->validate($rules, [
            'phone.required' => 'Sila isi nombor telefon.',
            'phone.max' => 'Nombor telefon terlalu panjang (maksimum :max aksara).',
        ]);

        $user->fill(['name' => $data['name'], 'phone' => $data['phone'] ?? null, 'bio' => $data['bio'] ?? null]);

        if ($request->hasFile('avatar')) {
            $this->deleteAvatar($user);
            $user->avatar_path = $this->storeAvatar($request->file('avatar')->getRealPath(), $user);
        } elseif ($request->boolean('remove_avatar')) {
            $this->deleteAvatar($user);
            $user->avatar_path = null;
        }
        $user->save();

        if ($user->isStudent() && $user->student) {
            $user->student->update(['phone' => $data['phone'], 'address' => $data['address'] ?? null]);
        }

        return redirect()->route('profile.edit')->with('success', 'Profil berjaya dikemaskini.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => $data['password']]);

        return redirect()->route('profile.edit')->with('success', 'Kata laluan berjaya ditukar.');
    }

    /** Sajikan gambar profil: pemilik sendiri atau kakitangan sahaja (disimpan di disk peribadi). */
    public function avatar(User $user)
    {
        $viewer = auth()->user();
        abort_unless($viewer->id === $user->id || $viewer->isStaff(), 403);
        abort_unless($user->avatar_path && Storage::disk('local')->exists($user->avatar_path), 404);

        return response()->file(Storage::disk('local')->path($user->avatar_path), [
            'Cache-Control' => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** Pangkas ke segi empat tepat 256px dan simpan semula sebagai JPEG (membuang metadata & kandungan palsu). */
    private function storeAvatar(string $path, User $user): string
    {
        $src = @imagecreatefromstring((string) file_get_contents($path));
        abort_unless($src, 422, 'Fail gambar tidak sah.');

        $w = imagesx($src);
        $h = imagesy($src);
        $side = min($w, $h);
        $dst = imagecreatetruecolor(256, 256);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, intdiv($w - $side, 2), intdiv($h - $side, 2), 256, 256, $side, $side);

        ob_start();
        imagejpeg($dst, null, 85);
        $jpeg = ob_get_clean();

        $name = 'avatars/'.$user->id.'-'.bin2hex(random_bytes(6)).'.jpg';
        Storage::disk('local')->put($name, $jpeg);

        return $name;
    }

    private function deleteAvatar(User $user): void
    {
        if ($user->avatar_path) {
            Storage::disk('local')->delete($user->avatar_path);
        }
    }
}
