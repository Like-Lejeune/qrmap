<?php
// Contenus bilingues de l'application visiteur : version anglaise des noms
// affichés. Vide = le visiteur anglophone voit le texte français.
// (Les noms de pièces anglais sont dans le JSON floors.rooms, clé « name_en ».)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            $table->string('label_en')->nullable()->after('label');
            $table->string('description_en')->nullable()->after('description');
        });
        Schema::table('floors', function (Blueprint $table) {
            $table->string('label_en', 100)->nullable()->after('label');
        });
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->string('location_label_en')->nullable()->after('location_label');
        });
    }

    public function down(): void
    {
        Schema::table('destinations', fn (Blueprint $t) => $t->dropColumn(['label_en', 'description_en']));
        Schema::table('floors', fn (Blueprint $t) => $t->dropColumn('label_en'));
        Schema::table('qr_codes', fn (Blueprint $t) => $t->dropColumn('location_label_en'));
    }
};
