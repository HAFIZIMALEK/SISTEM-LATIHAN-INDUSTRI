<?php

namespace App\Mail;

use App\Models\CompanySupervisor;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Pautan masuk portal SV syarikat. */
class SupervisorAccessMail extends Mailable
{
    public function __construct(public CompanySupervisor $supervisor)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Akses Portal SV Latihan Industri - '.$this->supervisor->company->name);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.supervisor-access', with: ['link' => $this->supervisor->link()]);
    }
}
