<?php
// Contour libre de l'étage : [{x, y, cx?, cy?}, …] en % du bâtiment, null = rectangle.
// cx, cy : point de contrôle quand le côté qui part de ce coin est arrondi.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('floors', fn (Blueprint $table) => $table->json('outline')->nullable()->after('rooms'));
    }

    public function down(): void
    {
        Schema::table('floors', fn (Blueprint $table) => $table->dropColumn('outline'));
    }
};
