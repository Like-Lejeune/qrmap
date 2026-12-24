<?php
// app/Mail/WelcomeActivationMail.php — bienvenue + code d'activation (français ou anglais)
// Envoi direct, sans file d'attente : l'hébergement n'a pas de « queue worker ».

namespace App\Mail;

use App\Models\User;
use App\Services\AccountActivation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class WelcomeActivationMail extends Mailable
{
    public function __construct(public User $user, public string $code)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('qrmap.noreply'), 'QRMap'),
            replyTo: [new Address(config('qrmap.contact'), 'QRMap')],
            subject: __('Bienvenue sur QRMap — votre code : :code', ['code' => $this->code]),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome-activation',
            text: 'emails.welcome-activation-text',
            with: [
                'firstName' => explode(' ', trim($this->user->name))[0],
                'minutes'   => AccountActivation::CODE_MINUTES,
                'contact'   => config('qrmap.contact'),
            ],
        );
    }
}
