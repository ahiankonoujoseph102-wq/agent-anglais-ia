<?php

namespace App\Support;

use App\Enums\Language;
use App\Enums\Level;
use App\Models\User;

/**
 * Langues enseignées (config/languages.php).
 */
final class Languages
{
    public static function default(): Language
    {
        return Language::tryFrom((string) config('languages.default')) ?? Language::English;
    }

    /**
     * Langues proposées aux élèves, dans l'ordre de la configuration.
     *
     * @return list<Language>
     */
    public static function ready(): array
    {
        $ready = [];

        foreach ((array) config('languages.list', []) as $code => $settings) {
            $language = Language::tryFrom((string) $code);

            if ($language !== null && ($settings['ready'] ?? false)) {
                $ready[] = $language;
            }
        }

        return $ready === [] ? [self::default()] : $ready;
    }

    public static function isReady(Language $language): bool
    {
        return in_array($language, self::ready(), true);
    }

    /** Plus d'une langue proposée : il faut un choix à l'écran. */
    public static function hasChoice(): bool
    {
        return count(self::ready()) > 1;
    }

    /** Langue d'une valeur reçue (formulaire, colonne), sinon la langue par défaut. */
    public static function resolve(Language|string|null $value): Language
    {
        if ($value instanceof Language) {
            return $value;
        }

        return Language::tryFrom((string) $value) ?? self::default();
    }

    public static function variety(Language $language): string
    {
        return (string) config("languages.list.{$language->value}.variety", '');
    }

    /**
     * Niveau de l'élève dans une langue : anglais = users.level (comme avant) ; autre langue = programme actif
     * de cette langue, sinon son évaluation gratuite de cette langue.
     */
    public static function levelFor(User $user, Language $language): ?Level
    {
        if ($language === Language::English) {
            return $user->level;
        }

        return $user->activeProgramIn($language)->first()?->level
            ?? $user->assessmentIn($language)->first()?->level;
    }

    /**
     * Une langue est-elle proposée à cet élève ? Proposée à tous (`ready`), ou, avant, seulement à l'équipe et
     * aux comptes de test, qui l'essaient avant l'ouverture.
     */
    public static function offeredTo(?User $user, Language $language): bool
    {
        return $language === Language::English
            || self::isReady($language)
            || ($user !== null && ($user->isStaff() || (bool) $user->is_test_account));
    }
}
