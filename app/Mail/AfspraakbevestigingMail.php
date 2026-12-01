<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AfspraakbevestigingMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public object $afspraak
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bevestiging van uw afspraak bij SmilePro',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'afspraakbevestiging.email',
        );
    }
}
