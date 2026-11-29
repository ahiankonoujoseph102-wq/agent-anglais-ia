<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Attestation de niveau PAR LANGUE : un élève peut valider l'A1 d'anglais et l'A1 d'allemand.
 * Toute attestation d'avant vaut « en » (anglais).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attestations', function (Blueprint $table) {
            $table->string('language', 2)->default('en')->after('user_id');
        });

        Schema::table('attestations', function (Blueprint $table) {
            // Le nouvel index d'abord : la clé étrangère garde toujours un index.
            $table->unique(['user_id', 'level', 'language']);
        });

        Schema::table('attestations', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'level']);
        });
    }

    public function down(): void
    {
        Schema::table('attestations', function (Blueprint $table) {
            $table->unique(['user_id', 'level']);
        });

        Schema::table('attestations', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'level', 'language']);
            $table->dropColumn('language');
        });
    }
};
