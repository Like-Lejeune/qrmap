<?php
// app/Mail/ResetPasswordMail.php — lien « mot de passe oublié » (français ou anglais)

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ResetPasswordMail extends Mailable
{
    public function __construct(public User $user, public string $token)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('qrmap.noreply'), 'QRMap'),
            replyTo: [new Address(config('qrmap.contact'), 'QRMap')],
            subject: __('Choisissez un nouveau mot de passe QRMap'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reset-password',
            text: 'emails.reset-password-text',
            with: [
                'firstName' => explode(' ', trim($this->user->name))[0],
                'minutes'   => config('auth.passwords.users.expire'),
                'contact'   => config('qrmap.contact'),
                'link'      => $this->link(),
            ],
        );
    }

    /**
     * Le lien part toujours vers l'adresse officielle du site (APP_URL), jamais vers celle
     * annoncée par le navigateur : une requête truquée ne peut pas détourner le lien secret.
     */
    private function link(): string
    {
        $params = ['token' => $this->token, 'email' => $this->user->email];
        $site   = rtrim((string) config('app.url'), '/');

        return in_array(parse_url($site, PHP_URL_HOST), [null, false, 'localhost', '127.0.0.1'], true)
            ? route('password.reset', $params)
            : $site . route('password.reset', $params, false);
    }
}
