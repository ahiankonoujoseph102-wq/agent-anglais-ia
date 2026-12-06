<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Unités du programme officiel traduites dans la langue de l'interface de l'élève quand elle n'est pas celle des
 * notes du programme (App\Support\Curriculum\UnitTranslations) : une ligne par langue apprise, langue
 * d'interface, niveau et unité, partagée par tous les élèves.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curriculum_translations', function (Blueprint $table) {
            $table->id();
            $table->string('key', 40)->unique();
            $table->json('content');
            $table->string('provider', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_translations');
    }
};
