<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Log masuk dengan Google (OAuth 2.0 / OpenID Connect, aliran "authorization code").
 *
 * Hanya pengguna yang SUDAH mempunyai akaun Sistem LI boleh masuk; akaun dipadankan
 * mengikut emel Google yang disahkan, kemudian ID Google disimpan supaya pautan kekal.
 */
class GoogleAuthController extends Controller
{
    private const AUTH_URL = 'https://accounts.google.com/o/oauth2/v2/auth';
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';
    private const USERINFO_URL = 'https://openidconnect.googleapis.com/v1/userinfo';

    /** Hantar pengguna ke halaman pilih akaun Google */
    public function redirect(Request $request)
    {
        if (! $this->configured()) {
            return $this->fail('Log masuk dengan Google belum disediakan. Sila log masuk dengan emel dan kata laluan.');
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);
        $request->session()->put('google_oauth_remember', $request->boolean('remember'));

        return redirect()->away(self::AUTH_URL.'?'.http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
            'access_type' => 'online',
        ]));
    }

    /** Google memanggil semula ke sini selepas pengguna memilih akaun */
    public function callback(Request $request)
    {
        $expected = $request->session()->pull('google_oauth_state');
        $remember = (bool) $request->session()->pull('google_oauth_remember', false);

        if ($request->filled('error')) {
            return $this->fail('Log masuk dengan Google dibatalkan.');
        }
        if (! $expected || ! is_string($request->query('state')) || ! hash_equals($expected, $request->query('state'))) {
            return $this->fail('Sesi log masuk Google tidak sah atau telah tamat. Sila cuba lagi.');
        }
        if (! $this->configured() || ! $request->filled('code')) {
            return $this->fail('Log masuk dengan Google gagal. Sila cuba lagi.');
        }

        try {
            $token = Http::asForm()->timeout(15)->post(self::TOKEN_URL, [
                'code' => $request->query('code'),
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => $this->redirectUri(),
                'grant_type' => 'authorization_code',
            ]);
            if ($token->failed() || ! $token->json('access_token')) {
                Log::warning('Google OAuth: tukar kod gagal', ['status' => $token->status(), 'body' => mb_substr($token->body(), 0, 300)]);

                return $this->fail('Google menolak permintaan log masuk. Semak tetapan Client ID, Client Secret dan Redirect URI.');
            }

            $info = Http::withToken($token->json('access_token'))->timeout(15)->get(self::USERINFO_URL);
            if ($info->failed()) {
                return $this->fail('Tidak dapat membaca maklumat akaun Google. Sila cuba lagi.');
            }
        } catch (Throwable $e) {
            Log::warning('Google OAuth ralat: '.$e->getMessage());

            return $this->fail('Tidak dapat menghubungi Google. Semak sambungan internet dan cuba lagi.');
        }

        $googleId = (string) $info->json('sub');
        $email = mb_strtolower(trim((string) $info->json('email')));
        if ($googleId === '' || $email === '' || $info->json('email_verified') !== true) {
            return $this->fail('Emel akaun Google ini belum disahkan oleh Google.');
        }

        $user = User::where('google_id', $googleId)->first()
            ?? User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (! $user) {
            return $this->fail("Tiada akaun Sistem LI untuk {$email}. Gunakan emel yang didaftarkan dalam sistem, atau hubungi koordinator LI.");
        }
        if ($user->google_id && $user->google_id !== $googleId) {
            return $this->fail('Akaun ini telah dipautkan dengan akaun Google yang lain.');
        }

        if (! $user->google_id) {
            $user->forceFill(['google_id' => $googleId])->save();
        }
        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    private function configured(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }

    /** Mesti sama tepat dengan "Authorized redirect URI" dalam Google Cloud Console */
    private function redirectUri(): string
    {
        return config('services.google.redirect') ?: route('google.callback');
    }

    private function fail(string $message)
    {
        return redirect()->route('login')->withErrors(['google' => $message]);
    }
}
