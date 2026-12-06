<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Lien du groupe WhatsApp des abonnés (« Réglages » → « Club des abonnés ») : valeur de départ donnée par le
 * fondateur, posée seulement si le réglage n'existe pas encore. Il se change ou se vide ensuite dans « Réglages ».
 */
return new class extends Migration
{
    private const KEY = 'club.whatsapp_link';

    public function up(): void
    {
        // Édition partenaire : le groupe du fondateur n'est pas le sien ; elle colle le lien de son groupe dans « Réglages ».
        if (config('platform.edition') === 'partner') {
            return;
        }

        DB::table('settings')->insertOrIgnore([
            'key' => self::KEY,
            'value' => 'https://chat.whatsapp.com/LIwa0gAQrc4FwPbJBnhrlm',
        ]);
    }

    public function down(): void
    {
        DB::table('settings')->where('key', self::KEY)->delete();
    }
};
