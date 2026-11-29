<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Langue étudiée en ce moment par l'élève (users.study_language, vide = anglais), choisie dans
 * « Mon espace » : formule, programme et séance du jour suivent cette langue. Les séances du jour,
 * « Mes cours » et les bilans de niveau gardent leur langue (temps du jour compté par langue).
 */
return new class extends Migration
{
    private const TABLES = ['lessons', 'course_sessions', 'level_tests'];

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('study_language', 2)->nullable()->after('level');
        });

        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->string('language', 2)->default('en')->after('user_id');
            });
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropColumn('language');
            });
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('study_language');
        });
    }
};
