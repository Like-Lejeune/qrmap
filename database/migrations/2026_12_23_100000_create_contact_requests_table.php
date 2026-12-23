<?php
// database/migrations/2026_12_23_100000_create_contact_requests_table.php
// Demandes reçues par le formulaire /contact (et le simulateur de l'accueil).

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_requests', function (Blueprint $table) {
            $table->id();
            $table->string('subject', 40)->default('contact');   // demo, diagnostic, signaletique, contact
            $table->string('name', 120);
            $table->string('organization', 160)->nullable();
            $table->string('phone', 40);
            $table->string('email', 160)->nullable();
            $table->string('building_type', 60)->nullable();
            $table->text('message')->nullable();
            $table->json('simulation')->nullable();               // paramètres du simulateur, si présents
            $table->string('source', 255)->nullable();            // page d'origine
            $table->string('status', 20)->default('new');         // new, contacted, won, lost
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_requests');
    }
};
