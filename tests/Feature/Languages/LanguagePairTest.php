<?php

namespace Tests\Feature\Languages;

use App\Enums\Level;
use App\Models\CurriculumTranslation;
use App\Models\User;
use App\Support\Curriculum\Curriculum;
use App\Support\Curriculum\UnitTranslations;
use App\Support\Gemini\TeacherSetup;
use App\Support\Languages\LanguagePair;
use App\Support\Languages\Languages;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Paires de langues : ce que reçoit le professeur, langue de la reconnaissance de la voix, programme, traduction
 * des unités, inscription et « Mon compte ».
 */
class LanguagePairTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_original_pair_is_untouched(): void
    {
        $user = User::factory()->create();
        $pair = LanguagePair::forUser($user);

        $this->assertTrue($pair->isOriginal());
        $this->assertSame('', $pair->preamble());
        $this->assertSame('Teach English to French speakers.', $pair->adapt('Teach English to French speakers.'));
    }

    public function test_german_taught_in_french_keeps_french_explanations_and_standard_german(): void
    {
        $user = User::factory()->create(['locale' => 'fr', 'target_language' => 'de']);
        $text = TeacherSetup::assessment($user, 5)['systemInstruction']['parts'][0]['text'];

        $this->assertStringStartsWith('LANGUAGE PAIR', $text);
        $this->assertStringContainsString('You teach German', $text);
        $this->assertStringContainsString('STANDARD GERMAN', $text);
        $this->assertStringNotContainsString('AMERICAN English', $text);
        $this->assertStringContainsString('the German teacher of', $text);
        $this->assertSame(['de-DE', 'fr-FR'], Languages::transcription($user));
    }

    public function test_french_taught_in_english_swaps_both_languages_in_one_pass(): void
    {
        $user = User::factory()->create(['locale' => 'en', 'target_language' => 'fr']);
        $pair = LanguagePair::forUser($user);

        $this->assertSame('Explain in English, then practise French.', $pair->adapt('Explain in French, then practise English.'));

        $setup = TeacherSetup::lesson($user, 15);
        $text = $setup['systemInstruction']['parts'][0]['text'];

        $this->assertStringContainsString('STANDARD FRENCH', $text);
        $this->assertStringContainsString('speak French like a native speaker from France', $text);
        $this->assertSame(['fr-FR', 'en-US'], $setup['inputAudioTranscription']['languageCodes']);
        // Les noms des fonctions et leurs valeurs permises ne changent jamais.
        $this->assertSame(TeacherSetup::END_LESSON, $setup['tools'][0]['functionDeclarations'][0]['name']);
        $this->assertStringContainsString('in English', $setup['tools'][0]['functionDeclarations'][0]['parameters']['properties']['summary']['description']);
    }

    public function test_a_learner_never_learns_the_language_of_the_site(): void
    {
        $this->assertSame(['en', 'de'], Languages::targets('fr'));
        $this->assertSame(['fr', 'de'], Languages::targets('en'));
        $this->assertSame(['fr', 'en'], Languages::targets('de'));

        $user = User::factory()->create(['locale' => 'en', 'target_language' => 'en']);
        $this->assertSame('fr', Languages::targetOf($user));
    }

    public function test_registration_saves_the_site_language_and_the_language_to_learn(): void
    {
        $this->get('/inscription?lang=de')->assertOk()->assertSee('Französisch', false);

        $this->post('/inscription', [
            'name' => 'Lena Weber',
            'country' => 'TG',
            'phone' => '90 11 22 33',
            'email' => 'lena@example.com',
            'password' => 'motdepasse',
            'target_language' => 'en',
        ])->assertRedirect();

        $user = User::query()->where('email', 'lena@example.com')->firstOrFail();
        $this->assertSame('de', $user->locale);
        $this->assertSame('en', $user->target_language);
    }

    public function test_the_account_page_changes_the_languages_only_before_the_assessment(): void
    {
        $user = User::factory()->create(['locale' => 'fr', 'target_language' => 'en']);

        $this->actingAs($user)->put('/compte/langues', ['locale' => 'fr', 'target_language' => 'de'])->assertRedirect();
        $this->assertSame('de', $user->fresh()->target_language);

        // Le site ne peut pas être dans la langue apprise.
        $this->actingAs($user)->put('/compte/langues', ['locale' => 'de', 'target_language' => 'de'])->assertSessionHasErrors('locale');

        $user->assessment()->create(['allowed_seconds' => 300, 'used_seconds' => 300, 'level' => 'A2', 'status' => 'completed']);
        $this->actingAs($user)->put('/compte/langues', ['locale' => 'en', 'target_language' => 'en'])->assertRedirect();
        $this->assertSame('de', $user->fresh()->target_language, 'Après l\'évaluation, la langue apprise ne change plus.');
        $this->assertSame('en', $user->fresh()->locale);
    }

    public function test_a_unit_is_translated_once_into_the_language_of_the_site(): void
    {
        config(['services.text.providers' => ['gemini'], 'services.gemini.key' => 'cle']);
        $source = Curriculum::rawUnit(Level::A1, 1, 'fr');
        $answer = [
            'title' => 'Bonjour! Begrüßungen',
            'objectives' => array_map(fn ($o) => 'DE: '.$o, $source['objectives']),
            'vocabulary' => array_map(fn ($word, $meaning) => ['word' => 'falsch', 'meaning' => 'DE '.$meaning], array_keys($source['vocabulary']), $source['vocabulary']),
            'grammar' => $source['grammar'], 'functions' => $source['functions'], 'pronunciation' => $source['pronunciation'],
            'spoken' => $source['spoken'], 'pitfalls' => $source['pitfalls'],
            'situations' => array_map(fn ($s) => ['title' => 'DE '.$s['title'], 'description' => 'DE '.$s['description']], $source['situations']),
        ];
        Http::fake(['*/interactions' => Http::response(['steps' => [['type' => 'model_output', 'content' => [['type' => 'text', 'text' => json_encode($answer)]]]]])]);

        $this->assertNotNull(UnitTranslations::prepare('fr', 'de', Level::A1, 1));
        $this->assertNotNull(UnitTranslations::prepare('fr', 'de', Level::A1, 1));
        Http::assertSentCount(1);
        $this->assertSame(1, CurriculumTranslation::query()->count());

        app()->setLocale('de');
        Curriculum::flush();
        $unit = Curriculum::unit(Level::A1, 1, 'fr');

        $this->assertSame('Bonjour! Begrüßungen', $unit->title);
        $this->assertSame('de', $unit->notes);
        // Les mots appris ne sont jamais remplacés par la traduction.
        $this->assertArrayHasKey('bonjour', $unit->vocabulary);
        $this->assertArrayNotHasKey('falsch', $unit->vocabulary);

        app()->setLocale('en');
        Curriculum::flush();
        $this->assertSame('en', Curriculum::unit(Level::A1, 1, 'fr')->notes);
    }
}
