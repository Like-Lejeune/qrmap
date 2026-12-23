<?php
// database/migrations/2026_12_23_140000_add_role_to_users_table.php
// Rôle des comptes : « user » (client / établissement) ou « super_admin » (équipe QRMap).
// À la migration, les e-mails listés dans QRMAP_SUPER_ADMINS deviennent super administrateurs ;
// si la variable est vide, le premier compte créé l'est.
// Ensuite : php artisan qrmap:super-admin email@exemple.com [--retirer]

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('user')->after('email');
        });

        $emails = array_filter(array_map(fn ($e) => strtolower(trim($e)), explode(',', (string) env('QRMAP_SUPER_ADMINS', ''))));
        if ($emails) {
            DB::table('users')->whereIn(DB::raw('LOWER(email)'), $emails)->update(['role' => 'super_admin']);
        } elseif ($first = DB::table('users')->min('id')) {
            DB::table('users')->where('id', $first)->update(['role' => 'super_admin']);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
