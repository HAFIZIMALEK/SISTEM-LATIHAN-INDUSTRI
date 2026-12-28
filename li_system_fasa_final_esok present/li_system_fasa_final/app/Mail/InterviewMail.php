<?php

namespace App\Mail;

use App\Models\Interview;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Emel temu bual: jemputan / perubahan / pembatalan kepada SV, dan jawapan SV kepada koordinator. */
class InterviewMail extends Mailable
{
    /** @param 'invited'|'changed'|'cancelled'|'confirmed'|'reschedule' $event */
    public function __construct(public Interview $interview, public string $event)
    {
    }

    public function toSupervisor(): bool
    {
        return in_array($this->event, ['invited', 'changed', 'cancelled'], true);
    }

    public function envelope(): Envelope
    {
        $subject = [
            'invited' => 'Jemputan temu bual LI',
            'changed' => 'Perubahan temu bual LI',
            'cancelled' => 'Temu bual LI dibatalkan',
            'confirmed' => 'SV mengesahkan temu bual LI',
            'reschedule' => 'SV meminta masa lain untuk temu bual LI',
        ][$this->event];
        $staff = $this->interview->interviewer;
        $sv = $this->interview->supervisor;

        return new Envelope(
            replyTo: $this->toSupervisor()
                ? ($staff ? [new Address($staff->email, $staff->name)] : [])
                : [new Address($sv->email, $sv->name)],
            subject: $subject.' - '.$this->interview->placement->student->user->name,
        );
    }

    public function content(): Content
    {
        $sv = $this->interview->supervisor;

        return new Content(view: 'emails.interview', with: [
            'link' => $this->toSupervisor()
                ? ($sv->isActive() ? $sv->link() : null)
                : route('interviews.show', $this->interview),
        ]);
    }
}
