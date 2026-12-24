<?php
// app/Http/Controllers/Auth/ActivationController.php — page de saisie du code d'activation

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AccountActivation;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ActivationController extends Controller
{
    public function __construct(private AccountActivation $activation)
    {
    }

    public function show(Request $request)
    {
        $user = $request->user();
        if (!$user->needsActivation()) {
            return redirect()->intended(route('dashboard'));
        }

        return view('auth.activation', [
            'email' => $user->email,
            'wait'  => $this->activation->secondsBeforeResend($user),
        ]);
    }

    public function confirm(Request $request)
    {
        // « 123 456 » ou « 123-456 » sont acceptés
        $request->merge(['code' => preg_replace('/\D/', '', (string) $request->input('code'))]);
        $request->validate(['code' => 'required|digits:6'], [
            'code.*' => __('Saisissez les 6 chiffres du code reçu par e-mail.'),
        ]);

        return match ($this->activation->confirm($request->user(), $request->input('code'))) {
            'ok'    => redirect()->intended(route('dashboard'))
                ->with('success', __('Adresse e-mail confirmée. Bienvenue sur QRMap !')),
            'wrong' => back()->withErrors(['code' => __('Code incorrect. Vérifiez les 6 chiffres.')]),
            default => back()->withErrors(['code' => __('Ce code a expiré. Demandez-en un nouveau ci-dessous.')]),
        };
    }

    public function resend(Request $request)
    {
        if (!$request->user()->needsActivation()) {
            return redirect()->route('dashboard');
        }

        return $this->backWithResult($this->activation->send($request->user()));
    }

    /** Corriger une adresse mal saisie à l'inscription (tant que le compte n'est pas activé). */
    public function changeEmail(Request $request)
    {
        $user = $request->user();
        if (!$user->needsActivation()) {
            return redirect()->route('dashboard');
        }

        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ]);
        if ($wait = $this->activation->secondsBeforeResend($user)) {
            return back()->withInput()->withErrors(['email' => __('Patientez :n secondes avant de changer d\'adresse.', ['n' => $wait])]);
        }

        try {
            $user->forceFill(['email' => $data['email'], 'activation_code' => null])->save();
        } catch (UniqueConstraintViolationException) {
            return back()->withErrors(['email' => __('Cette adresse e-mail est déjà utilisée.')]);
        }

        return $this->backWithResult($this->activation->send($user));
    }

    private function backWithResult(string $result)
    {
        return match ($result) {
            'sent'   => redirect()->route('activation.show')->with('status', __('Un nouveau code vient d\'être envoyé.')),
            'wait'   => redirect()->route('activation.show')->with('status', __('Un code vient déjà d\'être envoyé. Patientez une minute avant d\'en demander un autre.')),
            default  => redirect()->route('activation.show')->withErrors(['code' => __('L\'e-mail n\'a pas pu être envoyé. Réessayez dans un instant.')]),
        };
    }
}
