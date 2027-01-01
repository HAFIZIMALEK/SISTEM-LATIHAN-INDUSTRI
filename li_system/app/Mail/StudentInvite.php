<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Makluman akaun pelajar baharu dengan pautan tetapkan kata laluan. */
class StudentInvite extends Mailable
{
    public function __construct(public User $student, public string $link)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Akaun Sistem LI anda');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.student-invite');
    }
}
