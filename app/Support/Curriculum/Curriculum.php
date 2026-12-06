<?php

namespace App\Support\Curriculum;

use App\Enums\Level;
use App\Support\Languages\Languages;
use RuntimeException;

/**
 * Le programme officiel de A1 à C2, lu dans resources/curriculum/{niveau}.php.
 *
 * Chaque fichier renvoie ['title' => …, 'units' => [12 unités]]. Le contenu est
 * modifiable sans toucher au code ; le test CurriculumTest vérifie sa structure.
 *
 * Un programme par langue apprise : anglais dans resources/curriculum/{niveau}.php (notes en français),
 * allemand dans resources/curriculum/de/ (notes en français), français dans resources/curriculum/fr/
 * (notes en anglais, pour les anglophones et les germanophones). Titres et objectifs (seuls textes montrés à
 * l'élève) traduits dans resources/curriculum/i18n/{langue apprise}-{langue de l'interface}.php quand la langue
 * de l'interface n'est pas celle des notes.
 */
class Curriculum
{
    public const UNITS_PER_LEVEL = 12;

    /**
     * Thèmes autorisés pour les situations (personnalisation du programme).
     */
    public const TAGS = [
        'work', 'studies', 'travel', 'business', 'exam', 'conversation',
        'market', 'family', 'transport', 'health', 'admin', 'education', 'tech', 'phone',
    ];

    /**
     * Langue des notes de chaque programme (titres, objectifs, explications).
     */
    public const NOTES_LANGUAGE = ['en' => 'fr', 'de' => 'fr', 'fr' => 'en'];

    /**
     * @var array<string, array<int, Unit>>
     */
    private static array $cache = [];

    /**
     * @var array<string, array<string, mixed>>
     */
    private static array $i18n = [];

    /**
     * @var array<string, array<string, mixed>>
     */
    private static array $raw = [];

    /**
     * Titre du niveau, en français.
     */
    public static function title(Level $level, string $language = Languages::ENGLISH): string
    {
        $language = self::language($language);

        return (string) (self::translation($language)['levels'][$level->value] ?? self::raw($level, $language)['title']);
    }

    /**
     * @return array<int, Unit> indexées de 1 à 12
     */
    public static function units(Level $level, string $language = Languages::ENGLISH): array
    {
        $language = self::language($language);
        $key = $language.':'.$level->value.':'.self::displayLocale($language);

        return self::$cache[$key] ??= self::load($level, $language);
    }

    public static function unit(Level $level, int $number, string $language = Languages::ENGLISH): Unit
    {
        return self::units($level, $language)[$number] ?? throw new RuntimeException("Unité {$number} introuvable pour {$level->value}.");
    }

    /**
     * Langues qui ont un programme.
     *
     * @return list<string>
     */
    public static function languages(): array
    {
        return array_keys(self::NOTES_LANGUAGE);
    }

    /**
     * Chemin du fichier de données d'un niveau.
     */
    public static function path(Level $level, string $language = Languages::ENGLISH): string
    {
        $folder = self::language($language) === Languages::ENGLISH ? '' : self::language($language).'/';

        return resource_path('curriculum/'.$folder.strtolower($level->value).'.php');
    }

    private static function language(string $language): string
    {
        return array_key_exists($language, self::NOTES_LANGUAGE) ? $language : Languages::ENGLISH;
    }

    /**
     * Langue dans laquelle montrer titres et objectifs : celle de l'interface si une traduction existe, sinon
     * celle des notes du programme.
     */
    private static function displayLocale(string $language): string
    {
        $locale = app()->getLocale();

        return $locale !== self::NOTES_LANGUAGE[$language] && is_file(self::translationPath($language, $locale))
            ? $locale
            : self::NOTES_LANGUAGE[$language];
    }

    public static function translationPath(string $language, string $locale): string
    {
        return resource_path("curriculum/i18n/{$language}-{$locale}.php");
    }

    /**
     * Titres et objectifs traduits dans la langue de l'interface (vide sans traduction).
     *
     * @return array<string, mixed>
     */
    private static function translation(string $language): array
    {
        $locale = self::displayLocale($language);

        if ($locale === self::NOTES_LANGUAGE[$language]) {
            return [];
        }

        return self::$i18n[$language.'-'.$locale] ??= require self::translationPath($language, $locale);
    }

    /**
     * @return array<string, mixed>
     */
    private static function raw(Level $level, string $language): array
    {
        return self::$raw[$language.':'.$level->value] ??= require self::path($level, $language);
    }

    /**
     * @return array<int, Unit>
     */
    private static function load(Level $level, string $language): array
    {
        $units = [];
        $translated = self::translation($language)['units'][$level->value] ?? [];

        foreach (array_values(self::raw($level, $language)['units']) as $index => $unit) {
            $own = $translated[$index + 1] ?? [];
            $units[$index + 1] = new Unit(
                level: $level,
                number: $index + 1,
                title: $own['title'] ?? $unit['title'],
                objectives: $own['objectives'] ?? $unit['objectives'],
                vocabulary: $unit['vocabulary'],
                grammar: $unit['grammar'],
                functions: $unit['functions'],
                pronunciation: $unit['pronunciation'],
                spoken: $unit['spoken'] ?? [],
                pitfalls: $unit['pitfalls'] ?? [],
                language: $language,
                situations: array_map(
                    fn (array $situation, int $i) => new Situation(
                        $own['situations'][$i]['title'] ?? $situation['title'],
                        $own['situations'][$i]['description'] ?? $situation['description'],
                        $situation['tags'],
                    ),
                    $unit['situations'],
                    array_keys($unit['situations']),
                ),
            );
        }

        return $units;
    }
}
