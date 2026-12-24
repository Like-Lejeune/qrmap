<?php

// =============================================
// app/Http/Controllers/Auth/AuthController.php
// =============================================
namespace App\Http\Controllers\Auth;
 
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountActivation;
use App\Services\LoginLimiter;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
 
class AuthController extends Controller
{
    public function __construct(private LoginLimiter $limiter)
    {
    }

    public function showLogin()
    {
        return view('auth.login');
    }
 
    public function login(Request $request, AccountActivation $activation)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);
 
        $result = $this->limiter->attempt($request, $credentials['email'], $credentials['password'], $request->boolean('remember'));

        if ($result === 'ok') {
            $request->session()->regenerate();
            if ($request->user()->needsActivation()) {
                return $this->toActivation($request->user(), $activation);
            }
            return redirect()->intended(route('dashboard'));
        }
 
        if ($result === 'locked') {
            $n = $this->limiter->minutesLeft($request, $credentials['email']);
            return back()->withErrors(['email' => $n > 1
                ? __('Trop d\'essais. Réessayez dans :n minutes, ou choisissez un nouveau mot de passe.', ['n' => $n])
                : __('Trop d\'essais. Réessayez dans une minute, ou choisissez un nouveau mot de passe.')])->onlyInput('email');
        }

        return back()->withErrors(['email' => __('Identifiants invalides.')])->onlyInput('email');
    }
 
    public function showRegister()
    {
        return view('auth.register');
    }
 
    public function register(Request $request, AccountActivation $activation)
    {
        // Formulaire envoyé deux fois (double-clic, connexion lente) : le compte existe déjà
        // avec ce mot de passe, on ouvre la session au lieu d'afficher une erreur.
        if ($this->loginExisting($request)) {
            return $this->afterRegister($request, $activation);
        }

        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|max:255|unique:users',
            'password'   => 'required|min:8|confirmed',
        ]);
 
        $user = (new User([
            'name'     => $data['first_name'] . ' ' . $data['last_name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'locale'   => app()->getLocale(),   // langue choisie au moment de l'inscription
        ]))->forceFill(['activation_required' => true]);

        try {
            $user->save();
            Auth::login($user);
        } catch (UniqueConstraintViolationException) {
            // Les deux envois sont arrivés au même instant : l'autre vient de créer le compte
            if (!$this->loginExisting($request)) {
                return back()->withInput($request->except('password', 'password_confirmation'))
                    ->withErrors(['email' => __('Cette adresse e-mail est déjà utilisée.')]);
            }
        }

        return $this->afterRegister($request, $activation);
    }

    private function loginExisting(Request $request): bool
    {
        $email = $request->input('email');
        $password = $request->input('password');

        return is_string($email) && is_string($password) && $email !== '' && $password !== ''
            && User::where('email', $email)->exists()
            && $this->limiter->attempt($request, $email, $password) === 'ok';   // même limite d'essais qu'à la connexion
    }

    private function afterRegister(Request $request, AccountActivation $activation)
    {
        $request->session()->regenerate();

        return $request->user()->needsActivation()
            ? $this->toActivation($request->user(), $activation)
            : redirect()->route('dashboard');
    }

    /** Envoie le code si besoin, puis ouvre la page de saisie. */
    private function toActivation(User $user, AccountActivation $activation)
    {
        $redirect = redirect()->route('activation.show');

        return $activation->ensureCode($user) === 'failed'
            ? $redirect->withErrors(['code' => __('L\'e-mail n\'a pas pu être envoyé. Réessayez dans un instant.')])
            : $redirect;
    }
 
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
