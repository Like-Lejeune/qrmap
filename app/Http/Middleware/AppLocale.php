<?php
// app/Http/Middleware/AppLocale.php
//
// Langue de l'espace gestionnaire (connexion, tableau de bord, éditeurs…) :
//   1. choix fait avec le sélecteur FR/EN (mémorisé en session) ;
//   2. langue enregistrée sur le compte (users.locale) ;
//   3. langue du navigateur (fr ou en), sinon français.
// Les textes sont écrits en français dans les vues avec __('…') ; leur
// traduction anglaise est dans lang/en.json.
// Le site vitrine a sa propre règle (SiteLocale, appliqué ensuite sur ses routes).

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;

class AppLocale
{
    public const LOCALES = ['fr', 'en'];

    public function handle(Request $request, Closure $next)
    {
        $locale = $request->hasSession() ? $request->session()->get('app_locale') : null;
        if (!in_array($locale, self::LOCALES, true)) {
            $locale = $request->user()?->locale;
        }
        if (!in_array($locale, self::LOCALES, true)) {
            $locale = $request->getPreferredLanguage(self::LOCALES) ?: 'fr';
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
