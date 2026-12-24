<?php
// app/Http/Middleware/PublicVisitor.php

namespace App\Http\Middleware;

use App\Support\Tenancy;
use Closure;
use Illuminate\Http\Request;

/**
 * Pages publiques de scan : un QR code s'ouvre pour tout le monde, y compris pour un
 * gestionnaire connecté à un autre compte. Le filtre de compte est suspendu pendant
 * cette requête seulement.
 */
class PublicVisitor
{
    public function handle(Request $request, Closure $next)
    {
        return Tenancy::withoutFilter(fn () => $next($request));
    }
}
