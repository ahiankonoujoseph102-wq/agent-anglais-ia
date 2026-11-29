<?php

namespace App\Support\Curriculum;

use App\Enums\Language;
use App\Enums\Level;
use RuntimeException;

/**
 * Le programme officiel de A1 à C2, lu dans resources/curriculum/{niveau}.php
 * pour l'anglais et resources/curriculum/{langue}/{niveau}.php pour les autres
 * langues (allemand : resources/curriculum/de/). L'anglais est la langue par
 * défaut de chaque méthode : rien ne change pour les appels d'avant.
 *
 * Chaque fichier renvoie ['title' => …, 'units' => [12 unités]]. Le contenu est
 * modifiable sans toucher au code ; le test CurriculumTest vérifie sa structure.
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
     * @var array<string, array<int, Unit>>
     */
    private static array $cache = [];

    /**
     * @var array<string, array<string, mixed>>
     */
    private static array $raw = [];

    /**
     * Titre du niveau, en français.
     */
    public static function title(Level $level, Language $language = Language::English): string
    {
        return (string) self::raw($level, $language)['title'];
    }

    /**
     * Le programme de ce niveau existe-t-il pour cette langue ?
     */
    public static function available(Level $level, Language $language = Language::English): bool
    {
        return is_file(self::path($level, $language));
    }

    /**
     * @return array<int, Unit> indexées de 1 à 12
     */
    public static function units(Level $level, Language $language = Language::English): array
    {
        return self::$cache[self::key($level, $language)] ??= self::load($level, $language);
    }

    public static function unit(Level $level, int $number, Language $language = Language::English): Unit
    {
        return self::units($level, $language)[$number]
            ?? throw new RuntimeException("Unité {$number} introuvable pour {$level->value} ({$language->value}).");
    }

    /**
     * Chemin du fichier de données d'un niveau.
     */
    public static function path(Level $level, Language $language = Language::English): string
    {
        $file = strtolower($level->value).'.php';

        return $language === Language::English
            ? resource_path('curriculum/'.$file)
            : resource_path('curriculum/'.$language->value.'/'.$file);
    }

    private static function key(Level $level, Language $language): string
    {
        return $language->value.':'.$level->value;
    }

    /**
     * @return array<string, mixed>
     */
    private static function raw(Level $level, Language $language): array
    {
        $path = self::path($level, $language);

        if (! is_file($path)) {
            throw new RuntimeException("Programme introuvable pour {$level->value} ({$language->value}).");
        }

        return self::$raw[self::key($level, $language)] ??= require $path;
    }

    /**
     * @return array<int, Unit>
     */
    private static function load(Level $level, Language $language): array
    {
        $units = [];

        foreach (array_values(self::raw($level, $language)['units']) as $index => $unit) {
            $units[$index + 1] = new Unit(
                level: $level,
                number: $index + 1,
                title: $unit['title'],
                objectives: $unit['objectives'],
                vocabulary: $unit['vocabulary'],
                grammar: $unit['grammar'],
                functions: $unit['functions'],
                pronunciation: $unit['pronunciation'],
                spoken: $unit['spoken'] ?? [],
                pitfalls: $unit['pitfalls'] ?? [],
                situations: array_map(
                    fn (array $situation) => new Situation($situation['title'], $situation['description'], $situation['tags']),
                    $unit['situations'],
                ),
                language: $language,
            );
        }

        return $units;
    }
}
