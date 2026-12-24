<?php
// Activation des nouveaux comptes par code envoyé par e-mail.
// La confirmation elle-même est enregistrée dans users.email_verified_at (colonne d'origine).
// Les comptes créés avant cette mise à jour gardent activation_required = false :
// ils continuent à se connecter normalement.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('activation_required')->default(false)->after('email_verified_at');
            $table->string('activation_code', 64)->nullable()->after('activation_required');   // empreinte, jamais le code
            $table->timestamp('activation_expires_at')->nullable()->after('activation_code');
            $table->unsignedTinyInteger('activation_attempts')->default(0)->after('activation_expires_at');
            $table->timestamp('activation_sent_at')->nullable()->after('activation_attempts');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['activation_required', 'activation_code', 'activation_expires_at', 'activation_attempts', 'activation_sent_at']);
        });
    }
};
