<?php

namespace Tests\Feature\Languages;

use App\Enums\Level;
use App\Models\Assessment;
use App\Models\CurriculumTranslation;
use App\Models\Subscription;
use App\Models\User;
use App\Support\Curriculum\Curriculum;
use App\Support\Curriculum\UnitTranslations;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\BuildsPrograms;
use Tests\TestCase;

/**
 * Site en anglais et en allemand : les pages de l'élève et du visiteur ne laissent aucun texte en français
 * (hors noms propres, sélecteur de langue et contenu volontairement français).
 */
class InterfaceTranslationTest extends TestCase
{
    use BuildsPrograms, RefreshDatabase;

    /** Mots qui ne se trouvent qu'en français (texte visible d'une page anglaise ou allemande). */
    private const FRENCH = '/(?<![\p{L}\'])(vous|votre|vos|pour|avec|séances?|formules?|leçons?|aujourd\'hui|les|une|est|sur|dans|ou|à|au|du|et|mon|ma|mes|ici|plus)(?![\p{L}\'])/u';

    /**
     * @return array<string, array{0: string}>
     */
    public static function locales(): array
    {
        return ['anglais' => ['en'], 'allemand' => ['de']];
    }

    /**
     * Textes visibles restés en français (nœuds de texte et attributs lus par l'élève).
     *
     * @return list<string>
     */
    public static function leftovers(string $html): array
    {
        $html = preg_replace('#<(script|style|template)\b.*?</\1>#is', ' ', $html);
        $html = preg_replace('#<!--.*?-->#s', ' ', $html);
        // Contenu volontairement français ou propre à la langue apprise.
        $html = preg_replace('#<(nav) [^>]*class="lang-switch[^"]*"[^>]*>.*?</nav>#is', ' ', $html);
        $html = preg_replace('#<[^>]+lang="fr"[^>]*>.*?</[a-z0-9]+>#is', ' ', $html);

        $found = [];
        preg_match_all('#(?:title|aria-label|placeholder|alt)="([^"]*)"#u', $html, $attributes);

        foreach ([...$attributes[1], ...preg_split('/<[^>]*>/', $html)] as $text) {
            $text = trim(html_entity_decode(preg_replace('/\s+/u', ' ', $text), ENT_QUOTES));

            if ($text !== '' && preg_match(self::FRENCH, mb_strtolower($text)) === 1) {
                $found[] = $text;
            }
        }

        return array_values(array_unique($found));
    }

    private function learner(string $locale): User
    {
        $user = User::factory()->level(Level::A2)->create([
            'name' => $locale === 'de' ? 'Anna Schmidt' : 'Emily Brown',
            'locale' => $locale,
            'target_language' => $locale === 'de' ? 'en' : 'de',
            'country' => $locale === 'de' ? 'DE' : 'GB',
            'phone' => $locale === 'de' ? '+4915123456789' : '+447700900123',
        ]);
        Assessment::query()->forceCreate(['user_id' => $user->id, 'allowed_seconds' => 300, 'used_seconds' => 290, 'level' => Level::A2, 'feedback' => 'Good.', 'status' => 'completed', 'started_at' => now()->subDay(), 'ended_at' => now()->subDay()]);
        Subscription::factory()->for($user)->create();
        $this->translateUnits($locale === 'de' ? 'en' : 'de', $locale);
        app()->setLocale($locale);
        $this->buildProgram($user->fresh(), Level::A2);
        app()->setLocale('fr');

        return $user->fresh();
    }

    /**
     * Notes du programme déjà traduites dans la langue du site (en vrai : par le modèle texte, après la réponse).
     */
    private function translateUnits(string $language, string $locale): void
    {
        foreach (range(1, Curriculum::UNITS_PER_LEVEL) as $number) {
            $raw = Curriculum::rawUnit(Level::A2, $number, $language);
            $text = fn (array $items) => array_map(fn () => 'Text '.$number, $items);
            CurriculumTranslation::query()->create([
                'key' => UnitTranslations::key($language, $locale, Level::A2, $number),
                'content' => [
                    'title' => 'Unit '.$number,
                    'objectives' => $text($raw['objectives']), 'grammar' => $text($raw['grammar']), 'functions' => $text($raw['functions']),
                    'pronunciation' => $text($raw['pronunciation']), 'spoken' => $text($raw['spoken']), 'pitfalls' => $text($raw['pitfalls']),
                    'vocabulary' => array_map(fn () => 'word', $raw['vocabulary']),
                    'situations' => array_map(fn () => ['title' => 'Situation', 'description' => 'Text'], $raw['situations']),
                ],
                'provider' => 'gemini',
            ]);
        }

        UnitTranslations::forget();
        Curriculum::flush();
    }

    #[DataProvider('locales')]
    public function test_public_pages_are_translated(string $locale): void
    {
        foreach (['/inscription', '/connexion', '/mot-de-passe-oublie', '/', '/formules', '/confidentialite', '/comment-ca-marche', '/a-propos', '/avis', '/devenir-ambassadeur', '/contact', '/installer-l-application'] as $page) {
            $html = $this->get($page.'?lang='.$locale)->assertOk()->getContent();
            $this->assertStringContainsString('<html lang="'.$locale.'"', $html, $page);
            $this->assertSame([], self::leftovers($html), $page);
        }
    }

    #[DataProvider('locales')]
    public function test_a_missing_page_is_translated(string $locale): void
    {
        $html = $this->get('/page-absente?lang='.$locale)->assertNotFound()->getContent();
        $this->assertSame([], self::leftovers($html));
    }

    #[DataProvider('locales')]
    public function test_a_new_learner_sees_a_translated_assessment_and_dashboard(string $locale): void
    {
        $user = User::factory()->create(['name' => 'Sam Miller', 'locale' => $locale, 'target_language' => 'fr', 'country' => 'DE', 'phone' => '+4915199999999']);

        foreach (['/espace', '/evaluation', '/abonnement', '/compte'] as $page) {
            $html = $this->actingAs($user)->get($page)->assertOk()->getContent();
            $this->assertSame([], self::leftovers($html), $page);
        }
    }

    #[DataProvider('locales')]
    public function test_learner_pages_are_translated(string $locale): void
    {
        $user = $this->learner($locale);

        foreach (['/espace', '/seance', '/programme', '/programme/unites/1', '/mes-seances', '/compte', '/evaluation', '/abonnement', '/abonnement/essentiel', '/mes-cours', '/mes-cours/nouvelle', '/bienvenue?reecouter=1', '/contact', '/mon-avis', '/installer-l-application'] as $page) {
            $html = $this->actingAs($user)->get($page)->assertOk()->getContent();
            $this->assertSame([], self::leftovers($html), $page);
        }
    }
}
