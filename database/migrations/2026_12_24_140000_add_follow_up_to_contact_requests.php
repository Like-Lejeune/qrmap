<?php
// Suivi des demandes reçues : date de relance et historique des échanges.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_requests', function (Blueprint $table) {
            $table->date('follow_up_on')->nullable()->after('status');
        });

        Schema::create('contact_request_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body')->nullable();
            $table->string('status', 20)->nullable();   // nouvel état, si l'échange l'a changé
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_request_notes');
        Schema::table('contact_requests', fn (Blueprint $table) => $table->dropColumn('follow_up_on'));
    }
};
