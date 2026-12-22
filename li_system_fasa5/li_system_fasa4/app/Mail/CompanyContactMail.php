<?php

namespace App\Mail;

use App\Models\Company;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;

/** Emel terus daripada pelajar/kakitangan kepada PIC syarikat. Balasan pergi kepada penghantar. */
class CompanyContactMail extends Mailable
{
    public function __construct(
        public Company $company,
        public User $sender,
        public string $mailSubject,
        public string $mailBody,
        public ?string $resumePdf = null,
        public ?string $resumeName = null,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->sender->email, $this->sender->name)],
            subject: $this->mailSubject,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.company-contact');
    }

    public function attachments(): array
    {
        return $this->resumePdf
            ? [Attachment::fromData(fn () => $this->resumePdf, $this->resumeName ?? 'resume.pdf')->withMime('application/pdf')]
            : [];
    }
}
