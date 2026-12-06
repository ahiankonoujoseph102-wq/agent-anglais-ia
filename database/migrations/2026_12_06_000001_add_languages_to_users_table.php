<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Langue de l'interface (langue d'appui des explications) et langue apprise. Vides pour les comptes d'avant :
 * interface française et anglais appris (App\Support\Languages\Languages).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('locale', 5)->nullable()->after('country');
            $table->string('target_language', 5)->nullable()->after('locale');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['locale', 'target_language']);
        });
    }
};
