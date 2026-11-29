<?php

namespace Tests\Feature\Languages;

use App\Enums\AssessmentStatus;
use App\Enums\Language;
use App\Enums\Level;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\IgnoresSignalSilence;
use Tests\TestCase;

/**
 * Allemand, étape 4 : évaluation orale gratuite en allemand, une par compte ET par langue.
 */
class GermanAssessmentTest extends TestCase
{
    use IgnoresSignalSilence, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.gemini.key' => 'cle-de-test']);
        Http::fake(['*/auth_tokens' => Http::response(['name' => 'auth_tokens/jeton'])]);
        $this->freezeSecond();
    }

    private function tester(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_test_account' => true])->save();

        return $user;
    }

    public function test_before_the_opening_a_normal_learner_never_gets_german(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/espace')->assertDontSee('Apprenez aussi l\'allemand', false);
        $this->actingAs($user)->get('/evaluation?langue=allemand')->assertOk()->assertDontSee('Évaluation gratuite d\'allemand');

        $this->actingAs($user)->postJson('/evaluation/connexion?langue=allemand')->assertOk();
        $this->assertSame(Language::English, $user->assessment()->first()->language);
        $this->assertFalse($user->assessmentIn(Language::German)->exists());
    }

    public function test_a_test_account_passes_a_german_assessment_without_touching_english(): void
    {
        $user = $this->tester();
        $user->level = Level::B2;
        $user->save();
        $english = $user->assessment()->create(['status' => AssessmentStatus::Completed, 'started_at' => now()->subDay(), 'allowed_seconds' => 300, 'level' => Level::B2]);

        $this->actingAs($user)->get('/espace')->assertSee('Apprenez aussi l\'allemand', false)->assertSee('Passer mon évaluation gratuite d\'allemand');
        $this->actingAs($user)->get('/evaluation?langue=allemand')->assertOk()->assertSee('Évaluation gratuite d\'allemand');

        $connect = $this->actingAs($user)->postJson('/evaluation/connexion?langue=allemand')->assertOk();
        $this->assertStringContainsString('LANGUAGE TAUGHT: GERMAN', json_encode(Http::recorded()->last()[0]->data()));

        $this->travel(200)->seconds();
        $this->actingAs($user)->postJson('/evaluation/resultat?langue=allemand', ['level' => 'A1', 'feedback' => 'Un bon début.'])
            ->assertOk()->assertJsonPath('level', 'A1');

        $german = $user->assessmentIn(Language::German)->first();
        $this->assertSame(Language::German, $german->language);
        $this->assertSame(Level::A1, $german->level);
        // L'anglais ne bouge pas : niveau du compte et évaluation d'anglais.
        $this->assertSame(Level::B2, $user->fresh()->level);
        $this->assertSame(Level::B2, $english->fresh()->level);

        $this->travel(400)->seconds();
        $this->actingAs($user)->get('/evaluation?langue=allemand')->assertOk()
            ->assertSee('Votre niveau d\'allemand', false)->assertSee('Apprendre l\'allemand', false)->assertSee(route('language.choose'), false);
        $this->actingAs($user)->get('/espace')->assertSee('Voir mon résultat en allemand');
    }

    public function test_only_one_german_assessment_per_account(): void
    {
        $user = $this->tester();
        $this->actingAs($user)->postJson('/evaluation/connexion?langue=allemand')->assertOk();
        $this->travel(200)->seconds();
        $this->actingAs($user)->postJson('/evaluation/resultat?langue=allemand', ['level' => 'A2', 'feedback' => 'Bien.'])->assertOk();
        $this->travel(400)->seconds();
        $this->actingAs($user)->postJson('/evaluation/signal?langue=allemand');

        $this->actingAs($user)->postJson('/evaluation/connexion?langue=allemand')->assertStatus(409);
        $this->assertSame(1, $user->assessmentIn(Language::German)->count());
    }
}
