<?php
// app/Http/Controllers/Auth/PasswordResetController.php — mot de passe oublié

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordMail;
use App\Models\User;
use App\Services\AccountActivation;
use App\Services\LoginLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function request()
    {
        return view('auth.forgot-password');
    }

    /**
     * Envoie le lien. La réponse est la même que l'adresse ait un compte ou non, et l'envoi
     * se fait après la réponse : ni le texte ni le délai ne révèlent qui est client.
     */
    public function email(Request $request)
    {
        $email  = $request->validate(['email' => 'required|email|max:255'])['email'];
        $locale = app()->getLocale();

        dispatch(function () use ($email, $locale) {
            Password::sendResetLink(['email' => $email], function (User $user, string $token) use ($locale) {
                try {
                    Mail::to($user->email)->locale($user->locale ?: $locale)->send(new ResetPasswordMail($user, $token));
                } catch (\Throwable $e) {
                    Log::error('E-mail de mot de passe oublié non envoyé', ['user' => $user->id, 'error' => $e->getMessage()]);
                    Password::deleteToken($user);   // nouvel essai possible tout de suite
                }
            });
        })->afterResponse();

        return back()->withInput()->with('status', __('Si un compte existe avec cette adresse, vous allez recevoir un lien dans quelques instants. Regardez aussi dans les courriers indésirables.'));
    }

    public function show(Request $request, string $token)
    {
        return response()->view('auth.reset-password', ['token' => $token, 'email' => (string) $request->query('email')])
            ->header('Referrer-Policy', 'no-referrer');   // le lien secret ne part vers aucun autre site
    }

    public function store(Request $request, AccountActivation $activation, LoginLimiter $limiter)
    {
        $data = $request->validate([
            'token'    => 'required|string',
            'email'    => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset($data, function (User $user, string $password) use ($activation) {
            // Le changement déconnecte les autres appareils (middleware auth.session + nouveau remember_token)
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            if ($user->needsActivation()) {
                $activation->markVerified($user);   // le lien reçu prouve que l'adresse est la sienne
            }
        });

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => __('Ce lien n\'est plus valable. Demandez-en un nouveau.')]);
        }
        $limiter->clear($request, $data['email']);

        return redirect()->route('login')->withInput(['email' => $data['email']])
            ->with('status', __('Votre mot de passe est changé. Vous pouvez vous connecter.'));
    }
}
