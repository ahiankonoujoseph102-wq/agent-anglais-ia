<?php

namespace App\Support\Languages;

use App\Models\User;
use Carbon\Carbon;

/**
 * Langues de la plateforme (config/languages.php) : langue de l'interface (langue d'appui, dans laquelle le
 * professeur explique) et langue apprise. La paire par défaut (interface française, anglais appris) est celle
 * de Talkami d'origine : avec elle, rien ne change dans ce que reçoit le professeur.
 */
class Languages
{
    public const ENGLISH = 'en';

    public const FRENCH = 'fr';

    public const GERMAN = 'de';

    /**
     * @return list<string>
     */
    public static function locales(): array
    {
        $known = array_keys((array) config('languages.pairs'));
        $locales = array_values(array_intersect((array) config('languages.locales', ['fr']), $known));

        return $locales === [] ? [self::defaultLocale()] : $locales;
    }

    public static function defaultLocale(): string
    {
        $default = (string) config('languages.default_locale', self::FRENCH);

        return array_key_exists($default, (array) config('languages.pairs')) ? $default : self::FRENCH;
    }

    public static function isLocale(?string $code): bool
    {
        return is_string($code) && in_array($code, self::locales(), true);
    }

    /**
     * Langues qu'on peut apprendre avec une langue d'interface donnée.
     *
     * @return list<string>
     */
    public static function targets(?string $locale = null): array
    {
        $locale = self::isLocale($locale) ? $locale : self::defaultLocale();

        return array_values((array) config("languages.pairs.{$locale}", []));
    }

    public static function isTarget(?string $target, ?string $locale = null): bool
    {
        return is_string($target) && in_array($target, self::targets($locale), true);
    }

    public static function defaultTarget(?string $locale = null): string
    {
        $locale = self::isLocale($locale) ? $locale : self::defaultLocale();
        $target = (string) config("languages.default_target.{$locale}", '');

        return self::isTarget($target, $locale) ? $target : (self::targets($locale)[0] ?? self::ENGLISH);
    }

    /**
     * Langue d'interface d'un apprenant (sinon celle par défaut).
     */
    public static function localeOf(?User $user): string
    {
        $locale = $user?->getAttributes()['locale'] ?? null;

        return self::isLocale($locale) ? $locale : self::defaultLocale();
    }

    /**
     * Exécute $callback dans la langue d'interface de l'élève (e-mails et notifications envoyés hors d'une page :
     * relances, rappels, documents de révision), puis remet la langue d'avant.
     *
     * @template T
     *
     * @param  \Closure(): T  $callback
     * @return T
     */
    public static function withLocaleOf(?User $user, \Closure $callback): mixed
    {
        $previous = app()->getLocale();
        $previousCarbon = Carbon::getLocale();
        $locale = self::localeOf($user);
        app()->setLocale($locale);
        Carbon::setLocale($locale);

        try {
            return $callback();
        } finally {
            app()->setLocale($previous);
            Carbon::setLocale($previousCarbon);
        }
    }

    /**
     * Langue apprise par un apprenant, toujours compatible avec sa langue d'interface.
     */
    public static function targetOf(?User $user): string
    {
        $locale = self::localeOf($user);
        $target = $user?->getAttributes()['target_language'] ?? null;

        return self::isTarget($target, $locale) ? $target : self::defaultTarget($locale);
    }

    /**
     * La paire d'origine (interface française, anglais appris) : rien n'est adapté.
     */
    public static function isOriginal(?User $user): bool
    {
        return self::localeOf($user) === self::FRENCH && self::targetOf($user) === self::ENGLISH;
    }

    /**
     * Nom d'une langue, écrit dans la langue d'interface donnée (« allemand », « German », « Deutsch »).
     */
    public static function name(string $language, ?string $in = null): string
    {
        $in ??= app()->getLocale();

        return (string) (config("languages.names.{$in}.{$language}") ?? config("languages.names.fr.{$language}") ?? $language);
    }

    /**
     * Nom de la langue apprise (par l'apprenant connecté, sinon celle par défaut de la langue du site), écrit dans la
     * langue du site : « anglais », « French », « Deutsch ». Pour les textes des pages (« votre niveau d'anglais »).
     */
    public static function learning(?User $user = null): string
    {
        $user ??= auth()->user();
        $target = $user instanceof User && self::localeOf($user) === app()->getLocale()
            ? self::targetOf($user)
            : self::defaultTarget(app()->getLocale());

        return self::name($target);
    }

    /**
     * Nom d'une langue dans les consignes du professeur (en anglais).
     */
    public static function promptName(string $language): string
    {
        return (string) config("languages.prompt.{$language}", 'English');
    }

    public static function native(string $locale): string
    {
        return (string) config("languages.native.{$locale}", $locale);
    }

    /**
     * Code BCP-47 (reconnaissance de la voix, synthèse).
     */
    public static function speechCode(string $language): string
    {
        return (string) config("languages.speech.{$language}", 'en-US');
    }

    /**
     * Langues de la reconnaissance de la voix pendant une séance : la langue apprise, puis celle de l'élève.
     *
     * @return list<string>
     */
    public static function transcription(?User $user): array
    {
        return array_values(array_unique([self::speechCode(self::targetOf($user)), self::speechCode(self::localeOf($user))]));
    }

    /**
     * La langue apprise se change seulement avant l'évaluation et avant tout programme : le niveau, le programme et
     * l'historique sont ceux d'UNE langue. Ensuite, l'équipe remet l'évaluation à zéro (« Réinitialiser »).
     */
    public static function canChangeTarget(User $user): bool
    {
        return ! $user->assessment()->exists() && ! $user->programs()->exists();
    }
}
