<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Langue enseignée (« en » anglais, « de » allemand) sur l'évaluation, le
 * programme, l'abonnement et le paiement. Toute ligne d'avant vaut « en ».
 *
 * Évaluation gratuite : une par compte ET par langue (décision du fondateur,
 * 29 novembre 2026) : l'index unique passe de user_id à (user_id, language).
 */
return new class extends Migration
{
    private const TABLES = ['assessments', 'programs', 'subscriptions', 'payments'];

    public function up(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->string('language', 2)->default('en')->after('user_id');
            });
        }

        Schema::table('assessments', function (Blueprint $table) {
            // Le nouvel index d'abord : la clé étrangère garde toujours un index.
            $table->unique(['user_id', 'language']);
        });

        Schema::table('assessments', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
        });
    }

    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->unique(['user_id']);
        });

        Schema::table('assessments', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'language']);
        });

        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropColumn('language');
            });
        }
    }
};
