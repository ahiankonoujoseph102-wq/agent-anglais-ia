<?php

namespace Tests\Feature\Languages;

use App\Enums\AssessmentStatus;
use App\Enums\Language;
use App\Enums\Level;
use App\Models\User;
use App\Support\Gemini\TeacherSetup;
use App\Support\Languages;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Allemand, étape 3 : les professeurs enseignent l'allemand avec les mêmes consignes que l'anglais.
 */
class GermanTeacherSetupTest extends TestCase
{
    use RefreshDatabase;

    private function learner(): User
    {
        $user = User::factory()->create(['name' => 'Afi Mensah']);
        $user->level = Level::B1;
        $user->save();

        return $user;
    }

    public function test_english_conversations_never_receive_the_german_blocks(): void
    {
        $setup = TeacherSetup::assessment($this->learner(), 5);
        $text = $setup['systemInstruction']['parts'][0]['text'];

        $this->assertStringContainsString('AMERICAN ENGLISH (always)', $text);
        $this->assertStringNotContainsString('LANGUAGE TAUGHT: GERMAN', $text);
        $this->assertStringNotContainsString('de-DE', json_encode($setup));
    }

    public function test_a_german_assessment_teaches_standard_german_and_hears_german(): void
    {
        $setup = TeacherSetup::assessment($this->learner(), 5, language: Language::German);
        $text = $setup['systemInstruction']['parts'][0]['text'];

        $this->assertStringContainsString('LANGUAGE TAUGHT: GERMAN', $text);
        $this->assertStringContainsString('STANDARD GERMAN (always)', $text);
        $this->assertStringNotContainsString('AMERICAN ENGLISH (always)', $text);
        $this->assertSame(['de-DE', 'fr-FR'], $setup['inputAudioTranscription']['languageCodes']);
        // Le reste de la méthode est le même : même personnage, mêmes règles de compréhension.
        $this->assertStringContainsString('WHEN THE LEARNER DOES NOT UNDERSTAND', $text);
    }

    public function test_the_german_level_is_separate_from_the_english_level(): void
    {
        $user = $this->learner();

        $this->assertNull(Languages::levelFor($user, Language::German));

        $german = $user->assessmentIn(Language::German)->make(['status' => AssessmentStatus::Completed, 'started_at' => now(), 'allowed_seconds' => 300, 'level' => Level::A1]);
        $german->forceFill(['language' => Language::German])->save();

        $this->assertSame(Level::A1, Languages::levelFor($user->fresh(), Language::German));
        $this->assertSame(Level::B1, Languages::levelFor($user->fresh(), Language::English));
        $this->assertSame('A1', TeacherSetup::paceLevel('lesson', $user->fresh(), Language::German));
        $this->assertSame('B1', TeacherSetup::paceLevel('lesson', $user->fresh()));
    }

    public function test_a_german_level_test_lists_the_german_units(): void
    {
        $setup = TeacherSetup::levelTest($this->learner(), Level::A1, 10, language: Language::German);
        $text = $setup['systemInstruction']['parts'][0]['text'];

        $this->assertStringContainsString('Meine Familie', $text);
        $this->assertStringContainsString('LANGUAGE TAUGHT: GERMAN', $text);
    }
}
