<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array{name: string, email: string, subject: string, message: string}  $payload
     */
    public function __construct(
        public readonly array $payload
    ) {}

    /**
     * Définit l'enveloppe de l'email avec Reply-To sur l'expéditeur.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->payload['email'], $this->payload['name'])],
            subject: '[Portfolio] '.$this->payload['subject'],
        );
    }

    /**
     * Définit le template de contenu de l'email.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact',
            with: [
                'senderName' => $this->payload['name'],
                'senderEmail' => $this->payload['email'],
                'contactSubject' => $this->payload['subject'],
                'bodyMessage' => $this->payload['message'],
            ],
        );
    }
}
