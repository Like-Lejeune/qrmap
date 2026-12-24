<?php
// app/Http/Middleware/EnsureAccountActivated.php
// Un nouveau compte n'accède à l'espace gestionnaire qu'après avoir confirmé son adresse e-mail.

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAccountActivated
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()?->needsActivation()) {
            return $request->expectsJson()
                ? response()->json(['message' => __('Confirmez votre adresse e-mail pour continuer.')], 403)
                : redirect()->guest(route('activation.show'));
        }

        return $next($request);
    }
}
