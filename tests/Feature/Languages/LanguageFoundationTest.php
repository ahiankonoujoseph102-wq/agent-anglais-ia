<?php

namespace Tests\Feature\Languages;

use App\Enums\AssessmentStatus;
use App\Enums\Language;
use App\Enums\Level;
use App\Models\User;
use App\Support\Curriculum\Curriculum;
use App\Support\Languages;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Socle de l'allemand (étape 1) : invisible, l'anglais ne change pas.
 */
class LanguageFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_english_is_the_only_language_offered_until_german_is_ready(): void
    {
        $this->assertSame(Language::English, Languages::default());
        $this->assertSame([Language::English], Languages::ready());
        $this->assertFalse(Languages::hasChoice());

        config(['languages.list.de.ready' => true]);

        $this->assertSame([Language::English, Language::German], Languages::ready());
        $this->assertTrue(Languages::hasChoice());
    }

    public function test_language_names_are_in_french(): void
    {
        $this->assertSame("l'anglais", Language::English->withArticle());
        $this->assertSame("l'allemand", Language::German->withArticle());
        $this->assertSame('Allemand', Language::German->name());
        $this->assertSame(Language::English, Languages::resolve('xx'));
    }

    public function test_the_english_curriculum_is_read_from_the_same_files_as_before(): void
    {
        foreach (Level::cases() as $level) {
            $this->assertSame(
                resource_path('curriculum/'.strtolower($level->value).'.php'),
                Curriculum::path($level),
            );
            $this->assertSame(Curriculum::units($level), Curriculum::units($level, Language::English));
            $this->assertSame($level->value.'-01', Curriculum::unit($level, 1)->code());
        }
    }

    public function test_the_german_curriculum_lives_in_its_own_folder(): void
    {
        $this->assertSame(resource_path('curriculum/de/a1.php'), Curriculum::path(Level::A1, Language::German));
        $this->assertSame(
            is_file(resource_path('curriculum/de/a1.php')),
            Curriculum::available(Level::A1, Language::German),
        );
    }

    public function test_every_existing_row_is_english(): void
    {
        $user = User::factory()->create();
        $assessment = $user->assessment()->create(['status' => AssessmentStatus::InProgress, 'started_at' => now(), 'allowed_seconds' => 300]);

        $this->assertSame(Language::English, $assessment->fresh()->language);
    }

    public function test_one_free_assessment_per_account_and_per_language(): void
    {
        $user = User::factory()->create();
        $user->assessment()->create(['status' => AssessmentStatus::Completed, 'started_at' => now(), 'allowed_seconds' => 300, 'level' => Level::B1]);

        $german = $user->assessmentIn(Language::German)->make(['status' => AssessmentStatus::InProgress, 'started_at' => now(), 'allowed_seconds' => 300]);
        $german->forceFill(['language' => Language::German])->save();

        // Chaque relation ne voit que sa langue : l'évaluation d'anglais reste celle d'avant.
        $this->assertSame(Level::B1, $user->fresh()->assessment->level);
        $this->assertSame(Language::German, $user->fresh()->assessmentIn(Language::German)->first()->language);

        $this->expectException(QueryException::class);
        $user->assessment()->create(['status' => AssessmentStatus::InProgress, 'started_at' => now(), 'allowed_seconds' => 300]);
    }
}
