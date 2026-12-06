<?php

namespace Tests\Unit;

use App\Enums\Level;
use App\Support\Curriculum\Curriculum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Programmes officiels d'allemand (resources/curriculum/de) et de français (resources/curriculum/fr) : même
 * structure que celui d'anglais, phrases de la langue apprise entre « ».
 */
class MultilingualCurriculumTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: Level}>
     */
    public static function programmes(): array
    {
        $cases = [];

        foreach (['de', 'fr'] as $language) {
            foreach (Level::cases() as $level) {
                $cases[$language.'-'.$level->value] = [$language, $level];
            }
        }

        return $cases;
    }

    #[DataProvider('programmes')]
    public function test_each_level_has_twelve_complete_units(string $language, Level $level): void
    {
        $units = Curriculum::units($level, $language);

        $this->assertFileExists(Curriculum::path($level, $language));
        $this->assertCount(Curriculum::UNITS_PER_LEVEL, $units);
        $this->assertNotSame(Curriculum::title($level), Curriculum::title($level, $language));
        $titles = [];

        foreach ($units as $unit) {
            $label = $language.' '.$unit->code();
            $titles[] = $unit->title;

            $this->assertSame($language, $unit->language, $label);
            $this->assertGreaterThanOrEqual(2, count($unit->objectives), $label);
            $this->assertGreaterThanOrEqual(15, count($unit->vocabulary), $label);
            $this->assertLessThanOrEqual(25, count($unit->vocabulary), $label);
            $this->assertNotEmpty($unit->grammar, $label);
            $this->assertNotEmpty($unit->functions, $label);
            $this->assertNotEmpty($unit->pronunciation, $label);
            $this->assertNotEmpty($unit->spoken, $label);
            $this->assertNotEmpty($unit->pitfalls, $label);
            $this->assertCount(3, $unit->situations, $label);
            // Au moins une phrase de la langue apprise entre « » dans les fonctions orales (tableau de secours).
            $this->assertMatchesRegularExpression('/«[^»]+»/u', implode(' ', $unit->functions), $label);

            foreach ($unit->situations as $situation) {
                $this->assertNotSame('', trim($situation->description), $label);
                $this->assertSame([], array_diff($situation->tags, Curriculum::TAGS), $label);
            }
        }

        $this->assertSame($titles, array_unique($titles), $language.' '.$level->value.' : titres en double');
    }

    public function test_an_unknown_language_falls_back_to_english(): void
    {
        $this->assertSame(Curriculum::title(Level::A1), Curriculum::title(Level::A1, 'xx'));
    }
}
