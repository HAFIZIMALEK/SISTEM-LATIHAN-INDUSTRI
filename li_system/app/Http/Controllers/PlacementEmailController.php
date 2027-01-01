<?php

namespace App\Http\Controllers;

use App\Mail\CompanyContactMail;
use App\Models\CompanyMessage;
use App\Models\Placement;
use App\Support\LetterPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

/** Pelajar mengemel surat LI kepada syarikat yang dipohon, dengan koordinator pilihan sebagai CC. */
class PlacementEmailController extends Controller
{
    public function create(Placement $placement)
    {
        $this->authorize('email', $placement);
        $placement->load(['student.user', 'company', 'coordinator']);

        $student = $placement->student;
        $subject = 'Permohonan Latihan Industri - '.$student->user->name.' ('.$student->student_no.')';
        $body = "Saya {$student->user->name}, pelajar program {$student->programme}, ingin memohon untuk menjalani latihan industri di {$placement->company->name} "
            ."sebagai {$placement->job_title} dari {$placement->start_date->format('d/m/Y')} hingga {$placement->end_date->format('d/m/Y')}.\n\n"
            ."Bersama-sama ini disertakan surat permohonan LI untuk pertimbangan pihak tuan/puan. Pautan e-resume saya terdapat dalam surat tersebut.\n\n"
            ."Sekian, terima kasih.\n\n{$student->user->name}\n{$student->phone}";

        return view('placements.email', compact('placement', 'subject', 'body'));
    }

    public function store(Request $request, Placement $placement)
    {
        $this->authorize('email', $placement);

        $data = $request->validate([
            'subject' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $placement->load(['student.user', 'company', 'coordinator']);
        $company = $placement->company;
        $coordinator = $placement->coordinator;

        // Surat LI (termasuk resume) sentiasa dilampirkan
        $pdf = LetterPdf::make($placement)->output();
        $name = 'surat-li-'.$placement->student->student_no.'.pdf';

        $mail = Mail::to($company->contact_email, $company->contact_person);
        if ($coordinator) {
            $mail->cc($coordinator->email, $coordinator->name);
        }
        $mail->send(new CompanyContactMail($company, $request->user(), $data['subject'], $data['body'], $pdf, $name));

        CompanyMessage::create([
            'company_id' => $company->id,
            'user_id' => $request->user()->id,
            'to_email' => $company->contact_email,
            'subject' => $data['subject'],
            'body' => $data['body'],
            'attached_resume' => true,
        ]);
        $placement->update(['emailed_at' => now()]);

        return redirect()->route('placements.show', $placement)
            ->with('success', 'Emel berjaya dihantar kepada '.$company->contact_person.($coordinator ? ' (CC: '.$coordinator->name.')' : '').'.');
    }
}
