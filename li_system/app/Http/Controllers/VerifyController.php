<?php

namespace App\Http\Controllers;

use App\Models\Placement;

/** Halaman awam yang dibuka apabila kod QR pada surat diimbas: mengesahkan surat adalah sah. */
class VerifyController extends Controller
{
    public function show(string $token)
    {
        $placement = Placement::where('verify_token', $token)->with(['student.user', 'company', 'semester'])->first();

        return response()
            ->view('verify', ['placement' => $placement], $placement ? 200 : 404)
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
