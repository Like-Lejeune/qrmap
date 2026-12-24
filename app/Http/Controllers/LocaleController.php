<?php
// app/Http/Controllers/LocaleController.php — sélecteur FR/EN de l'espace gestionnaire

namespace App\Http\Controllers;

use App\Http\Middleware\AppLocale;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    /** GET /langue/{locale} : change la langue de l'interface et revient à la page précédente. */
    public function switch(Request $request, string $locale)
    {
        abort_unless(in_array($locale, AppLocale::LOCALES, true), 404);

        $request->session()->put('app_locale', $locale);
        if ($user = $request->user()) {
            $user->forceFill(['locale' => $locale])->save();
        }

        return redirect()->back(fallback: route('dashboard'));
    }
}
