<?php

namespace App\Http\Controllers;

use App\Models\Placement;

/** E-resume untuk syarikat: dibuka melalui pautan bertandatangan dalam surat LI, tanpa log masuk. */
class EResumeController extends Controller
{
    public function show(Placement $placement)
    {
        abort_unless($placement->status === 'approved', 404);
        $student = $placement->student()->with('user')->firstOrFail();
        abort_unless($student->resume, 404);

        return response()
            ->view('resumes.public', ['student' => $student, 'resume' => $student->resume->loadAll()])
            ->header('X-Robots-Tag', 'noindex, nofollow')
            ->header('Cache-Control', 'private, no-store');
    }
}
