<?php

namespace App\Support\Curriculum;

use App\Enums\Level;
use App\Models\CurriculumTranslation;
use App\Support\Languages\Languages;
use App\Support\Text\TextProviders;
use App\Support\Text\TextRequest;
use App\Support\Text\TextResult;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Traduction des unités du programme officiel dans la langue de l'interface quand elle n'est pas celle des notes
 * (un germanophone qui apprend le français lit des notes écrites en anglais ; un anglophone qui apprend
 * l'allemand, des notes écrites en français).
 *
 * Comme les tableaux des séances : préparée par le modèle texte (Gemini, puis OpenAI) APRÈS la réponse (defer),
 * jamais pendant l'affichage, gardée en base et partagée par tous les élèves de la même paire. Tant qu'elle
 * n'existe pas, la page montre les notes d'origine. Les phrases de la langue apprise (entre « ») ne sont
 * jamais traduites.
 */
class UnitTranslations
{
    /** Après un échec, aucune nouvelle demande pour cette unité pendant ce temps (secondes). */
    private const RETRY_AFTER = 900;

    /**
     * @var array<string, array<string, mixed>|null>
     */
    private static array $loaded = [];

    public static function key(string $language, string $locale, Level $level, int $unit): string
    {
        return sprintf('%s-%s-%s-%02d', $language, $locale, $level->value, $unit);
    }

    /**
     * Traduction gardée (ou null), lue une fois par requête.
     *
     * @return array<string, mixed>|null
     */
    public static function stored(string $language, string $locale, Level $level, int $unit): ?array
    {
        $key = self::key($language, $locale, $level, $unit);

        if (! array_key_exists($key, self::$loaded)) {
            try {
                self::$loaded[$key] = CurriculumTranslation::query()->where('key', $key)->value('content');
            } catch (Throwable) {
                self::$loaded[$key] = null;
            }
        }

        $content = self::$loaded[$key];

        return is_string($content) ? json_decode($content, true) : $content;
    }

    public static function forget(): void
    {
        self::$loaded = [];
    }

    /**
     * Fait préparer, après la réponse, les unités d'un niveau qui ne sont pas encore traduites.
     */
    public static function queue(string $language, string $locale, Level $level): void
    {
        if (! self::needed($language, $locale) || ! Cache::add("unit-translations-queued:{$language}-{$locale}-{$level->value}", true, 600)) {
            return;
        }

        defer(static function () use ($language, $locale, $level) {
            foreach (array_keys(Curriculum::units($level, $language)) as $number) {
                if (self::prepare($language, $locale, $level, $number) === null) {
                    return; // Fournisseur indisponible : on réessaiera plus tard.
                }
            }
        })->always();
    }

    public static function needed(string $language, string $locale): bool
    {
        return in_array($language, Curriculum::languages(), true)
            && Languages::isLocale($locale)
            && Curriculum::NOTES_LANGUAGE[$language] !== $locale;
    }

    /**
     * Traduit (si besoin) et garde une unité ; null si aucun fournisseur n'a répondu.
     *
     * @return array<string, mixed>|null
     */
    public static function prepare(string $language, string $locale, Level $level, int $number, int $timeout = 40): ?array
    {
        $key = self::key($language, $locale, $level, $number);

        if (($existing = CurriculumTranslation::query()->where('key', $key)->value('content')) !== null) {
            return is_string($existing) ? json_decode($existing, true) : $existing;
        }

        if (Cache::has('unit-translation-failed:'.$key)) {
            return null;
        }

        $lock = Cache::lock('unit-translation:'.$key, max(60, 2 * $timeout + 10));

        if (! $lock->get()) {
            return null;
        }

        try {
            $source = self::source(Curriculum::rawUnit($level, $number, $language));
            $result = TextProviders::generate(new TextRequest(
                kind: 'curriculum',
                instructions: self::instructions($language, $locale),
                parts: [TextRequest::text(json_encode($source, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT))],
                schema: self::schema(),
                schemaName: 'unit_translation',
                maxTokens: 4000,
                timeout: $timeout,
                effort: 'low',
            ), accept: fn (TextResult $result) => ($data = $result->json()) !== null && self::normalize($data, $source) !== null);

            if ($result === null) {
                Cache::put('unit-translation-failed:'.$key, true, self::RETRY_AFTER);

                return null;
            }

            $content = self::normalize($result->json(), $source);
            CurriculumTranslation::query()->updateOrCreate(['key' => $key], ['content' => $content, 'provider' => $result->provider]);
            unset(self::$loaded[$key]);

            return $content;
        } finally {
            $lock->release();
        }
    }

    private static function instructions(string $language, string $locale): string
    {
        $notes = Languages::promptName(Curriculum::NOTES_LANGUAGE[$language]);
        $into = Languages::promptName($locale);
        $taught = Languages::promptName($language);

        return "You translate one unit of an oral {$taught} course for learners whose language is {$into}. "
            ."The notes are written in {$notes}; translate every note into natural, clear {$into}. "
            ."NEVER translate the {$taught} words and sentences: everything between « » stays exactly as it is, and so do the vocabulary KEYS. "
            .'Translate the vocabulary VALUES (the meanings). Keep the same number of items in every list, in the same order. '
            .'Keep phonetic notations in [ ] unchanged. Do not add or remove information.';
    }

    /**
     * @param  array<string, mixed>  $unit
     * @return array<string, mixed>
     */
    private static function source(array $unit): array
    {
        return [
            'title' => $unit['title'],
            'objectives' => array_values($unit['objectives']),
            'vocabulary' => array_map(fn ($word, $meaning) => ['word' => (string) $word, 'meaning' => (string) $meaning], array_keys($unit['vocabulary']), $unit['vocabulary']),
            'grammar' => array_values($unit['grammar']),
            'functions' => array_values($unit['functions']),
            'pronunciation' => array_values($unit['pronunciation']),
            'spoken' => array_values($unit['spoken'] ?? []),
            'pitfalls' => array_values($unit['pitfalls'] ?? []),
            'situations' => array_map(fn (array $s) => ['title' => $s['title'], 'description' => $s['description']], $unit['situations']),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function schema(): array
    {
        $list = ['type' => 'array', 'items' => ['type' => 'string']];

        return [
            'type' => 'object',
            'properties' => [
                'title' => ['type' => 'string'],
                'objectives' => $list,
                'vocabulary' => ['type' => 'array', 'items' => [
                    'type' => 'object',
                    'properties' => ['word' => ['type' => 'string'], 'meaning' => ['type' => 'string']],
                    'required' => ['word', 'meaning'],
                ]],
                'grammar' => $list,
                'functions' => $list,
                'pronunciation' => $list,
                'spoken' => $list,
                'pitfalls' => $list,
                'situations' => ['type' => 'array', 'items' => [
                    'type' => 'object',
                    'properties' => ['title' => ['type' => 'string'], 'description' => ['type' => 'string']],
                    'required' => ['title', 'description'],
                ]],
            ],
            'required' => ['title', 'objectives', 'vocabulary', 'grammar', 'functions', 'pronunciation', 'spoken', 'pitfalls', 'situations'],
        ];
    }

    /**
     * Réponse acceptée seulement si elle garde la forme de l'unité (mêmes nombres d'éléments, mots appris intacts).
     *
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $source
     * @return array<string, mixed>|null
     */
    public static function normalize(array $data, array $source): ?array
    {
        $text = fn ($value, int $max = 400) => is_string($value) && trim($value) !== '' ? mb_substr(trim($value), 0, $max) : null;
        $out = ['title' => $text($data['title'] ?? null, 120)];

        if ($out['title'] === null) {
            return null;
        }

        foreach (['objectives', 'grammar', 'functions', 'pronunciation', 'spoken', 'pitfalls'] as $field) {
            $items = array_values(array_filter(array_map(fn ($v) => $text($v), (array) ($data[$field] ?? []))));

            if (count($items) !== count($source[$field])) {
                return null;
            }

            $out[$field] = $items;
        }

        $vocabulary = [];

        foreach ($source['vocabulary'] as $i => $item) {
            // Le mot appris vient TOUJOURS de la source : seul le sens est traduit.
            $meaning = $text($data['vocabulary'][$i]['meaning'] ?? null, 160);

            if ($meaning === null) {
                return null;
            }

            $vocabulary[$item['word']] = $meaning;
        }

        $out['vocabulary'] = $vocabulary;
        $out['situations'] = [];

        foreach ($source['situations'] as $i => $situation) {
            $title = $text($data['situations'][$i]['title'] ?? null, 120);
            $description = $text($data['situations'][$i]['description'] ?? null, 500);

            if ($title === null || $description === null) {
                return null;
            }

            $out['situations'][] = ['title' => $title, 'description' => $description];
        }

        return $out;
    }
}
