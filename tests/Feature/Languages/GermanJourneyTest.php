<?php

namespace Tests\Feature\Languages;

use App\Enums\AssessmentStatus;
use App\Enums\Language;
use App\Enums\LessonStatus;
use App\Enums\Level;
use App\Enums\ProgramLessonStatus;
use App\Enums\ProgramStatus;
use App\Enums\SubscriptionStatus;
use App\Http\Middleware\EnglishOnly;
use App\Models\Lesson;
use App\Models\Payment;
use App\Models\User;
use App\Support\AttestationPdf;
use App\Support\Curriculum\Curriculum;
use App\Support\PaymentChecks;
use App\Support\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\ConfiguresPayments;
use Tests\Concerns\IgnoresSignalSilence;
use Tests\TestCase;

/**
 * Allemand, étape 5 : langue étudiée (« Mon espace »), formule et paiement par langue, programme et séance
 * du jour en allemand, temps du jour séparé. L'anglais ne change pas.
 */
class GermanJourneyTest extends TestCase
{
    use ConfiguresPayments, IgnoresSignalSilence, RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        config(['filesystems.private_disk' => 'local', 'services.gemini.key' => 'cle-test']);
        Storage::fake('local');
        Http::fake(['*/auth_tokens' => Http::response(['name' => 'auth_tokens/jeton'])]);
        $this->freezeSecond();
        $this->configurePayments();
        $this->admin = User::factory()->admin()->create();
    }

    /** Compte de test avec un niveau d'anglais B2 et une évaluation d'allemand A1. */
    private function tester(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_test_account' => true, 'level' => Level::B2])->save();
        $user->assessment()->create(['status' => AssessmentStatus::Completed, 'started_at' => now()->subDays(2), 'allowed_seconds' => 300, 'level' => Level::B2]);
        $german = $user->assessmentIn(Language::German)->make(['status' => AssessmentStatus::Completed, 'started_at' => now()->subDay(), 'allowed_seconds' => 300, 'level' => Level::A1]);
        $german->forceFill(['language' => Language::German])->save();

        return $user;
    }

    private function payment(User $user, Language $language): Payment
    {
        $plan = Plan::find('essentiel');
        Storage::disk('local')->put('payment-proofs/'.$user->id.$language->value.'.png', 'image');
        $payment = $user->payments()->make([
            'plan' => $plan->key,
            'plan_name' => $plan->name,
            'daily_minutes' => $plan->dailyMinutes,
            'duration_days' => $plan->durationDays,
            'amount' => $plan->price,
            'currency' => 'FCFA',
            'country' => 'TG',
            'operator' => 'flooz',
            'operator_name' => 'Flooz',
            'recipient_number' => '+228 90 00 00 22',
            'proof_path' => 'payment-proofs/'.$user->id.$language->value.'.png',
            'checks' => array_map(fn (string $key) => ['key' => $key, 'label' => PaymentChecks::LABELS[$key], 'passed' => true, 'reason' => 'Bon.'], array_keys(PaymentChecks::LABELS)),
        ]);
        $payment->forceFill(['language' => $language])->save();

        return $payment;
    }

    private function questionnaire(User $user): void
    {
        config(['services.gemini.key' => null]);
        $this->actingAs($user)->post('/programme/questionnaire/1', ['goal' => 'travel']);
        $this->actingAs($user)->post('/programme/questionnaire/2', ['occupation' => 'Commerçant', 'interests' => 'musique']);
        $this->actingAs($user)->post('/programme/questionnaire/3', ['study_days' => [1, 2, 3, 4, 5, 6, 7], 'study_time' => '18:00']);
        $this->actingAs($user)->post('/programme/questionnaire/4', ['difficulties' => ['speaking']])->assertRedirect();
        config(['services.gemini.key' => 'cle-test']);
    }

    public function test_a_normal_learner_cannot_switch_to_german_before_the_opening(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/espace/langue', ['langue' => 'allemand'])->assertRedirect('/espace');
        $this->assertNull($user->fresh()->getAttributes()['study_language']);
        $this->assertSame(Language::English, $user->fresh()->studyLanguage());
    }

    public function test_the_german_path_from_the_formula_to_the_lesson(): void
    {
        $user = $this->tester();

        $this->actingAs($user)->get('/espace')->assertSee('Apprendre l\'allemand', false);
        $this->actingAs($user)->post('/espace/langue', ['langue' => 'allemand'])->assertRedirect('/espace');
        $user = $user->fresh();
        $this->assertSame(Language::German, $user->studyLanguage());

        $this->actingAs($user)->get('/espace')->assertSee('Vous apprenez l\'allemand', false)->assertSee('Revenir à l\'anglais', false);
        $this->actingAs($user)->get('/abonnement')->assertSee('Choisissez votre formule d\'allemand');

        // Paiement d'allemand : abonnement d'allemand, rien pour l'anglais.
        $subscription = $this->payment($user, Language::German)->grantProvisional();
        $this->assertSame(Language::German, $subscription->language);
        $this->assertSame(SubscriptionStatus::Provisional, $subscription->status);
        $this->assertTrue($user->fresh()->activeSubscription->is($subscription));
        $this->assertNull($user->fresh()->activeSubscriptionIn(Language::English)->first());

        // Questionnaire : programme d'allemand A1 (niveau de l'évaluation d'allemand, jamais le B2 d'anglais).
        $this->questionnaire($user->fresh());
        $program = $user->fresh()->activeProgram;
        $this->assertSame(Language::German, $program->language);
        $this->assertSame(Level::A1, $program->level);
        $this->assertStringStartsWith('DE-', $program->unit(1)->code());
        $this->assertNull($user->fresh()->activeProgramIn(Language::English)->first());
        $this->actingAs($user->fresh())->get('/programme')->assertOk()->assertSee($program->unit(1)->title);

        // Séance du jour en allemand : consignes d'allemand, séance notée « de ».
        $this->actingAs($user->fresh())->get('/seance')->assertOk()->assertSee('Ma séance du jour d\'allemand');
        $this->actingAs($user->fresh())->postJson('/seance/connexion')->assertOk();
        $lesson = Lesson::query()->where('user_id', $user->id)->latest('id')->first();
        $this->assertSame(Language::German, $lesson->language);
        Http::assertSent(fn ($request) => str_contains($request->url(), 'auth_tokens')
            && str_contains(json_encode($request->data()), 'LANGUAGE TAUGHT: GERMAN'));

        // « Mes cours » et bilan de niveau : anglais seulement pour le moment.
        $this->actingAs($user->fresh())->get('/mes-cours')->assertRedirect('/espace')->assertSessionHas('status', EnglishOnly::MESSAGE);
    }

    public function test_the_german_level_test_moves_to_german_a2_and_issues_a_german_attestation(): void
    {
        // Modèle texte indisponible : le programme suivant prend la présentation type.
        Http::fake(['*/interactions' => Http::response(['error' => ['status' => 'UNAVAILABLE']], 503)]);
        $user = $this->tester();
        $this->payment($user, Language::German)->approve($this->admin);
        $user->forceFill(['study_language' => Language::German])->save();
        $this->questionnaire($user->fresh());
        $program = $user->fresh()->activeProgram;
        $program->programLessons()->update(['status' => ProgramLessonStatus::Completed, 'completed_at' => now()]);
        $program->update(['status' => ProgramStatus::LevelTestDue]);

        $this->actingAs($user->fresh())->get('/bilan-niveau')->assertOk()->assertSee('Bilan de fin de niveau A1 d\'allemand');
        $this->actingAs($user->fresh())->postJson('/bilan-niveau/connexion')->assertOk();
        Http::assertSent(fn ($request) => str_contains($request->url(), 'auth_tokens')
            && str_contains(json_encode($request->data()), 'Hallo'));
        $this->travel(8)->minutes();
        $this->actingAs($user->fresh())->postJson('/bilan-niveau/resultat', ['passed' => true, 'feedback' => 'Sehr gut.', 'units_to_review' => []])
            ->assertOk()->assertJsonPath('next_level', 'A2');

        $user = $user->fresh();
        $this->assertSame(Level::B2, $user->level); // niveau d'anglais inchangé
        $this->assertSame(Language::German, $user->levelTests()->sole()->language);
        $attestation = $user->attestations()->sole();
        $this->assertSame(Language::German, $attestation->language);
        $this->assertSame(Level::A1, $attestation->level);
        $this->assertStringContainsString('EN ALLEMAND', AttestationPdf::html($attestation));
        $next = $user->activeProgram;
        $this->assertSame(Language::German, $next->language);
        $this->assertSame(Level::A2, $next->level);
        $this->assertStringStartsWith('DE-A2-', $next->unit(1)->code());
    }

    public function test_the_german_curriculum_is_complete_up_to_c2(): void
    {
        // Tous les niveaux d'allemand sont écrits : le bilan est ouvert à chaque niveau, C2 compris.
        foreach (Level::cases() as $level) {
            $this->assertTrue(Curriculum::available($level, Language::German), $level->value);
        }

        $user = $this->tester();
        $this->payment($user, Language::German)->approve($this->admin);
        $user->forceFill(['study_language' => Language::German])->save();
        $program = $user->programs()->make(['level' => Level::C2, 'start_level' => Level::C2, 'target_level' => Level::C2, 'status' => ProgramStatus::LevelTestDue, 'goal' => 'work', 'occupation' => 'x', 'study_days' => [1], 'difficulties' => ['speaking'], 'is_active' => true]);
        $program->forceFill(['language' => Language::German])->save();

        $this->actingAs($user->fresh())->get('/bilan-niveau')->assertOk();
    }

    public function test_daily_time_is_counted_per_language(): void
    {
        $user = $this->tester();
        $this->payment($user, Language::English)->approve($this->admin);
        $this->payment($user, Language::German)->approve($this->admin);
        $daily = Plan::find('essentiel')->dailyMinutes * 60;

        // Une séance d'anglais de 5 minutes aujourd'hui : rien de pris sur l'allemand.
        $english = $user->lessons()->create(['subscription_id' => $user->activeSubscriptionIn(Language::English)->first()->id, 'date' => today(), 'allowed_seconds' => 600, 'used_seconds' => 300, 'started_at' => now()->subMinutes(10), 'ended_at' => now()->subMinutes(5), 'status' => LessonStatus::Completed]);
        $this->assertSame(Language::English, $english->fresh()->language);

        $this->assertSame($daily - 300, $user->fresh()->remainingSecondsToday());
        $user->forceFill(['study_language' => Language::German])->save();
        $this->assertSame($daily, $user->fresh()->remainingSecondsToday());
    }

    public function test_a_new_english_formula_starts_after_the_english_one_only(): void
    {
        $user = $this->tester();
        $english = $this->payment($user, Language::English)->approve($this->admin);
        $german = $this->payment($user, Language::German)->approve($this->admin);

        // Deux langues : deux formules en même temps, chacune commence maintenant.
        $this->assertTrue($german->starts_at->equalTo($english->starts_at));
        $this->assertSame(Language::English, $english->language);
        $this->assertSame(Language::German, $german->language);
    }

    public function test_going_back_to_english_keeps_everything(): void
    {
        $user = $this->tester();
        $user->forceFill(['study_language' => Language::German])->save();

        $this->actingAs($user)->post('/espace/langue', ['langue' => 'anglais'])->assertRedirect('/espace');
        $this->assertSame(Language::English, $user->fresh()->studyLanguage());
        $this->assertSame(Level::B2, $user->fresh()->level);
        $this->actingAs($user->fresh())->get('/espace')->assertDontSee('Vous apprenez l\'allemand', false);
    }

    public function test_german_is_ignored_once_it_is_no_longer_offered(): void
    {
        $user = $this->tester();
        $user->forceFill(['study_language' => Language::German, 'is_test_account' => false])->save();

        $this->assertSame(Language::English, $user->fresh()->studyLanguage());
    }
}
