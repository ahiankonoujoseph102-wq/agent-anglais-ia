<?php

namespace App\Enums;

/**
 * Langue enseignée. Valeur stockée : code ISO 639-1 (« en », « de »).
 *
 * L'anglais est la langue d'origine du site : toute ligne d'avant l'allemand
 * vaut « en » (valeur par défaut des colonnes `language`).
 */
enum Language: string
{
    case English = 'en';
    case German = 'de';

    /** Nom en minuscules, dans une phrase : « apprendre l'anglais ». */
    public function label(): string
    {
        return match ($this) {
            self::English => 'anglais',
            self::German => 'allemand',
        };
    }

    /** Nom avec une majuscule, seul : « Anglais ». */
    public function name(): string
    {
        return ucfirst($this->label());
    }

    /** Avec l'article élidé : « l'anglais », « l'allemand ». */
    public function withArticle(): string
    {
        return "l'".$this->label();
    }

    /** Langue de référence (programme, transcription) : « en-US », « de-DE ». */
    public function locale(): string
    {
        return match ($this) {
            self::English => 'en-US',
            self::German => 'de-DE',
        };
    }

    /** Mot de l'adresse (?langue=allemand). */
    public function slug(): string
    {
        return $this->label();
    }

    public static function fromSlug(mixed $slug): ?self
    {
        foreach (self::cases() as $language) {
            if ($slug === $language->slug() || $slug === $language->value) {
                return $language;
            }
        }

        return null;
    }
}
