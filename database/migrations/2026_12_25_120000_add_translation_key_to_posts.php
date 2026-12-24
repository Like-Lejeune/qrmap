<?php
// Relie un article à sa traduction : les deux portent la même clé (translation_key).
// Sert au bouton FR/EN et aux balises hreflang lues par Google.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const PAIRS = [
        'pourquoi-on-se-perd'                    => 'why-people-get-lost',
        'carte-plein-ecran'                      => 'full-screen-map',
        'portes-multiples'                       => 'routes-through-real-doors',
        'espace-gestionnaire-bilingue'           => 'bilingual-manager-area',
        'dessiner-son-batiment-a-l-echelle'      => 'draw-your-building-to-scale',
        'des-trajets-plus-naturels'              => 'more-natural-routes',
        'verifier-les-trajets-avant-d-imprimer'  => 'check-every-route-before-printing',
    ];

    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('translation_key', 40)->nullable()->after('locale')->index();
        });
        foreach (self::PAIRS as $fr => $en) {
            if (DB::table('posts')->whereIn('slug', [$fr, $en])->count() === 2) {
                DB::table('posts')->whereIn('slug', [$fr, $en])->update(['translation_key' => substr(md5($fr), 0, 20)]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['translation_key']);
            $table->dropColumn('translation_key');
        });
    }
};
