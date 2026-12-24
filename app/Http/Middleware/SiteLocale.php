<?php
// app/Http/Middleware/SiteLocale.php
//
// Langue du site vitrine. Les pages françaises sont à la racine (/contact),
// les pages anglaises sous /en (/en/contact), avec les mêmes noms de route
// préfixés par « en. » (contact → en.contact).
//
//   Route::middleware(SiteLocale::class . ':en')

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

class SiteLocale
{
    public const LOCALES = ['fr', 'en'];

    public function handle(Request $request, Closure $next, string $locale = 'fr')
    {
        $locale = in_array($locale, self::LOCALES, true) ? $locale : 'fr';
        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }

    /** true si la page en cours est la version anglaise. */
    public static function isEn(): bool
    {
        return App::getLocale() === 'en';
    }

    /** Préfixe des liens internes : '' en français, '/en' en anglais. */
    public static function prefix(): string
    {
        return self::isEn() ? '/en' : '';
    }

    /**
     * URL de la page équivalente dans chaque langue, pour le sélecteur FR/EN
     * et les balises hreflang. Un article de blog renvoie vers sa traduction si elle
     * est publiée, sinon vers la liste des articles de l'autre langue.
     *
     * @return array{fr: string, en: string, same: bool}
     */
    public static function alternates(): array
    {
        $name = (string) Route::currentRouteName();
        $base = str_starts_with($name, 'en.') ? substr($name, 3) : $name;
        $same = $base !== 'blog.show';
        if (!$same) {
            $post = \App\Models\Post::where('slug', (string) request()->route('slug'))->first();
            if ($post?->is_live && $other = $post->translation()) {
                [$frPost, $enPost] = $post->locale === 'en' ? [$other, $post] : [$post, $other];

                return ['fr' => $frPost->url, 'en' => $enPost->url, 'same' => true];
            }
            $base = 'blog';
        }

        $fr = Route::has($base) ? route($base) : url('/');
        $en = Route::has('en.' . $base) ? route('en.' . $base) : url('/en');

        // Sur la page en cours, garder l'URL exacte (ex. article de blog)
        if (self::isEn()) {
            $en = $same ? $en : url()->current();
        } else {
            $fr = $same ? $fr : url()->current();
        }

        return ['fr' => $fr, 'en' => $en, 'same' => $same];
    }
}
