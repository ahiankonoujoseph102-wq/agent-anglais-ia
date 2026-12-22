<?php

namespace App\Support\Live;

use App\Models\User;
use App\Support\SiteSettings;

/**
 * « Séance plus rapide » (22 décembre 2026) : le professeur répond plus vite. Silence attendu avant sa réponse plus
 * court (services.live.fast_silence_ms au lieu de services.live.silence_ms), fin de tour du navigateur plus tôt
 * (silence + platform.live.fast_end_of_turn_margin au lieu de + 1 seconde), et consigne teacher.fast_replies
 * (répliques courtes, un petit mot de réaction d'abord). Mêmes voix, même fournisseur, aucun coût en plus.
 * Désactivé par défaut (« Réglages » → « Séance plus rapide ») : rien ne change tant que l'administrateur ne l'a pas
 * essayé ; « Administrateur et comptes de test seulement » permet de comparer avant les élèves.
 */
final class FastReplies
{
    public const SETTING = 'live.fast_replies';

    /** @var array<string, string> */
    public const MODES = [
        'off' => 'Désactivé (réglage actuel pour tout le monde)',
        'test' => 'Administrateur et comptes de test seulement',
        'all' => 'Tout le monde',
    ];

    public static function mode(): string
    {
        $value = SiteSettings::get(self::SETTING);

        return isset(self::MODES[$value]) ? $value : 'off';
    }

    public static function isOnFor(?User $user): bool
    {
        if ($user === null) {
            return false;
        }

        return match (self::mode()) {
            'all' => true,
            'test' => (bool) ($user->isStaff() || $user->is_test_account),
            default => false,
        };
    }
}
