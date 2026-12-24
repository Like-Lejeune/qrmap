<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            
        ]);
        // Langue de l'espace gestionnaire (FR/EN) sur toutes les pages web
        $middleware->web(append: [\App\Http\Middleware\AppLocale::class]);
        $middleware->validateCsrfTokens(except: [
            //'http://127.0.0.1:8000/acemomo/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Page de connexion ou d'inscription restée ouverte trop longtemps (erreur 419) :
        // on revient au formulaire, déjà rempli, au lieu d'afficher « Page Expired ».
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, \Illuminate\Http\Request $request) {
            if ($e->getStatusCode() === 419 && !$request->expectsJson() && $request->is('login', 'register', 'activation', 'activation/*', 'logout', 'mot-de-passe-oublie', 'nouveau-mot-de-passe')) {
                return redirect($request->is('register') ? '/register' : '/login')
                    ->withInput($request->except('_token', 'password', 'password_confirmation'))
                    ->withErrors(['email' => __('La page était restée ouverte trop longtemps. Réessayez.')]);
            }
        });
    })->create();
