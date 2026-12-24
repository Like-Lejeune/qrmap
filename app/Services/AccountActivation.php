<?php
// app/Services/AccountActivation.php
//
// Activation d'un nouveau compte : e-mail de bienvenue avec un code à 6 chiffres.
//  - le code n'est jamais stocké en clair (empreinte HMAC) ;
//  - il expire après CODE_MINUTES et après MAX_ATTEMPTS erreurs ;
//  - un seul envoi par RESEND_SECONDS, même si deux requêtes arrivent en même temps.

namespace App\Services;

use App\Mail\WelcomeActivationMail;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AccountActivation
{
    public const CODE_MINUTES   = 30;
    public const MAX_ATTEMPTS   = 5;
    public const RESEND_SECONDS = 60;

    /** Envoie un nouveau code. Retourne 'sent', 'wait' (envoi trop récent) ou 'failed'. */
    public function send(User $user): string
    {
        // Réservation atomique de l'envoi : un double-clic n'envoie qu'un e-mail
        $claimed = User::whereKey($user->id)
            ->where(fn ($q) => $q->whereNull('activation_sent_at')
                ->orWhere('activation_sent_at', '<=', now()->subSeconds(self::RESEND_SECONDS)))
            ->update(['activation_sent_at' => now()]);
        if (!$claimed) {
            return 'wait';
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        try {
            Mail::to($user->email)
                ->locale($user->locale ?: app()->getLocale())
                ->send(new WelcomeActivationMail($user, $code));
        } catch (\Throwable $e) {
            Log::error("E-mail d'activation non envoyé", ['user' => $user->id, 'error' => $e->getMessage()]);
            User::whereKey($user->id)->update(['activation_sent_at' => null]);   // nouvel essai possible tout de suite
            return 'failed';
        }

        $user->forceFill([
            'activation_code'       => $this->fingerprint($user, $code),
            'activation_expires_at' => now()->addMinutes(self::CODE_MINUTES),
            'activation_attempts'   => 0,
        ])->save();

        return 'sent';
    }

    /** Envoie un code seulement si le compte n'en a pas de valide (ex. à la connexion). */
    public function ensureCode(User $user): string
    {
        return $this->hasValidCode($user) ? 'wait' : $this->send($user);
    }

    public function hasValidCode(User $user): bool
    {
        return $user->activation_code
            && $user->activation_expires_at?->isFuture()
            && $user->activation_attempts < self::MAX_ATTEMPTS;
    }

    /** Vérifie le code et confirme l'adresse. Retourne 'ok', 'wrong' ou 'expired'. */
    public function confirm(User $user, string $code): string
    {
        $user->refresh();
        if ($user->email_verified_at) {
            return 'ok';
        }

        // Compte l'essai AVANT de comparer, en une requête : pas de contournement par requêtes simultanées
        $counted = $this->hasValidCode($user) ? User::whereKey($user->id)
            ->where('activation_attempts', '<', self::MAX_ATTEMPTS)
            ->increment('activation_attempts') : 0;
        if (!$counted) {
            return 'expired';
        }

        if (!hash_equals($user->activation_code, $this->fingerprint($user, $code))) {
            return $user->activation_attempts + 1 >= self::MAX_ATTEMPTS ? 'expired' : 'wrong';
        }

        $this->markVerified($user);
        return 'ok';
    }

    /** Enregistre l'adresse comme confirmée (users.email_verified_at). */
    public function markVerified(User $user): void
    {
        $user->forceFill([
            'email_verified_at'     => now(),
            'activation_code'       => null,
            'activation_expires_at' => null,
            'activation_attempts'   => 0,
        ])->save();
    }

    /** Secondes à attendre avant de pouvoir demander un autre code. */
    public function secondsBeforeResend(User $user): int
    {
        if (!$user->activation_sent_at) {
            return 0;
        }
        return max(0, self::RESEND_SECONDS - (int) $user->activation_sent_at->diffInSeconds(now()));
    }

    // L'adresse fait partie de l'empreinte : changer d'adresse annule l'ancien code
    private function fingerprint(User $user, string $code): string
    {
        return hash_hmac('sha256', $user->id . '|' . strtolower($user->email) . '|' . $code, (string) config('app.key'));
    }
}
