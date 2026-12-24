<?php
// app/Services/LoginLimiter.php
//
// Limite les essais de mot de passe :
//  - 5 erreurs par adresse e-mail et par connexion internet, puis 5 minutes d'attente ;
//  - 100 erreurs par connexion internet en 15 minutes, toutes adresses confondues (seuil haut :
//    plusieurs clients partagent souvent la même adresse IP chez les opérateurs mobiles).

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginLimiter
{
    public const MAX_PER_ACCOUNT = 5;
    public const ACCOUNT_SECONDS = 300;
    public const MAX_PER_IP      = 100;
    public const IP_SECONDS      = 900;

    /** Essaie d'ouvrir la session. Retourne 'ok', 'wrong' ou 'locked'. */
    public function attempt(Request $request, string $email, string $password, bool $remember = false): string
    {
        [$account, $ip] = $this->keys($request, $email);

        // L'essai est compté AVANT la vérification : des requêtes simultanées ne passent pas au travers
        if (RateLimiter::tooManyAttempts($ip, self::MAX_PER_IP)
            || RateLimiter::hit($account, self::ACCOUNT_SECONDS) > self::MAX_PER_ACCOUNT) {
            return 'locked';
        }
        if (Auth::attempt(['email' => $email, 'password' => $password], $remember)) {
            RateLimiter::clear($account);
            return 'ok';
        }
        RateLimiter::hit($ip, self::IP_SECONDS);

        return 'wrong';
    }

    /** Minutes à attendre avant le prochain essai. */
    public function minutesLeft(Request $request, string $email): int
    {
        [$account, $ip] = $this->keys($request, $email);
        $seconds = RateLimiter::tooManyAttempts($ip, self::MAX_PER_IP) ? RateLimiter::availableIn($ip) : RateLimiter::availableIn($account);

        return max(1, (int) ceil($seconds / 60));
    }

    /** Après un changement de mot de passe : le client peut se connecter tout de suite. */
    public function clear(Request $request, string $email): void
    {
        RateLimiter::clear($this->keys($request, $email)[0]);
    }

    private function keys(Request $request, string $email): array
    {
        return ['login:' . sha1(Str::transliterate(Str::lower(trim($email))) . '|' . $request->ip()), 'login-ip:' . $request->ip()];
    }
}
