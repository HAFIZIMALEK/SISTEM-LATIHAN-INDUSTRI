<?php

namespace App\Http\Controllers;

use App\Mail\CompanyContactMail;
use App\Models\Company;
use App\Models\CompanyMessage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

/** Hantar emel terus kepada PIC syarikat (emel dalam rekod syarikat). */
class CompanyMessageController extends Controller
{
    public function store(Request $request, Company $company)
    {
        $this->authorize('contact', $company);

        if (blank($company->contact_email)) {
            return back()->with('error', 'Syarikat ini tiada emel PIC.');
        }

        $data = $request->validate([
            'subject' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:5000'],
            'attach_resume' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();
        $pdf = $name = null;

        if ($request->boolean('attach_resume') && $user->isStudent() && $user->student?->resume) {
            $resume = $user->student->resume->loadAll();
            $pdf = Pdf::loadView('resumes.pdf', ['resume' => $resume, 'student' => $user->student])->setPaper('a4')->output();
            $name = 'resume-'.$user->student->student_no.'.pdf';
        }

        Mail::to($company->contact_email, $company->contact_person)
            ->send(new CompanyContactMail($company, $user, $data['subject'], $data['body'], $pdf, $name));

        CompanyMessage::create([
            'company_id' => $company->id,
            'user_id' => $user->id,
            'to_email' => $company->contact_email,
            'subject' => $data['subject'],
            'body' => $data['body'],
            'attached_resume' => $pdf !== null,
        ]);

        return redirect()->route('companies.show', $company)->with('success', 'Emel berjaya dihantar kepada '.$company->contact_person.'.');
    }
}
