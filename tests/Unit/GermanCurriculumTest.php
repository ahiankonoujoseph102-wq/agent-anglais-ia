<?php

namespace Tests\Unit;

use App\Enums\Language;
use App\Enums\Level;
use App\Support\Curriculum\Curriculum;
use App\Support\Curriculum\Unit;
use Tests\TestCase;

/**
 * Programme officiel d'allemand (resources/curriculum/de/*.php) : même structure
 * que l'anglais, situations au Togo ou dans un cadre international sans pays.
 */
class GermanCurriculumTest extends TestCase
{
    /**
     * Niveaux déjà écrits en allemand.
     *
     * @return list<Level>
     */
    private static function levels(): array
    {
        return array_values(array_filter(
            Level::cases(),
            fn (Level $level) => Curriculum::available($level, Language::German),
        ));
    }

    public function test_the_german_a1_exists(): void
    {
        $this->assertTrue(Curriculum::available(Level::A1, Language::German));
        $this->assertStringContainsString('allemand', Curriculum::title(Level::A1, Language::German));
    }

    public function test_the_german_a2_exists_and_follows_a1(): void
    {
        $this->assertTrue(Curriculum::available(Level::A2, Language::German));
        $this->assertStringContainsString('allemand', Curriculum::title(Level::A2, Language::German));
        $this->assertSame('DE-A2-01', Curriculum::unit(Level::A2, 1, Language::German)->code());
        // Le passé composé, base de l'A2, vient en premier.
        $this->assertStringContainsString('Perfekt', implode(' ', Curriculum::unit(Level::A2, 1, Language::German)->grammar));
    }

    public function test_the_german_b1_exists_and_follows_a2(): void
    {
        $this->assertTrue(Curriculum::available(Level::B1, Language::German));
        $this->assertStringContainsString('allemand', Curriculum::title(Level::B1, Language::German));
        $this->assertSame('DE-B1-01', Curriculum::unit(Level::B1, 1, Language::German)->code());
        // Le subjonctif II et le passif, piliers du B1, sont enseignés.
        $grammar = implode(' ', array_merge(...array_map(fn (Unit $unit) => $unit->grammar, Curriculum::units(Level::B1, Language::German))));
        $this->assertStringContainsString('Konjunktiv II', $grammar);
        $this->assertStringContainsString('Passiv', $grammar);
    }

    public function test_the_german_b2_exists_and_follows_b1(): void
    {
        $this->assertTrue(Curriculum::available(Level::B2, Language::German));
        $this->assertStringContainsString('allemand', Curriculum::title(Level::B2, Language::German));
        $this->assertSame('DE-B2-01', Curriculum::unit(Level::B2, 1, Language::German)->code());
        $grammar = implode(' ', array_merge(...array_map(fn (Unit $unit) => $unit->grammar, Curriculum::units(Level::B2, Language::German))));
        // Subjonctif I du discours indirect et subjonctif II passé.
        $this->assertStringContainsString('subjonctif I', $grammar);
        $this->assertStringContainsString('subjonctif II passé', $grammar);
    }

    public function test_the_german_c1_and_c2_exist(): void
    {
        foreach ([Level::C1, Level::C2] as $level) {
            $this->assertTrue(Curriculum::available($level, Language::German), $level->value);
            $this->assertStringContainsString('allemand', Curriculum::title($level, Language::German));
            $this->assertSame('DE-'.$level->value.'-01', Curriculum::unit($level, 1, Language::German)->code());
        }
    }

    public function test_each_written_level_has_twelve_complete_units(): void
    {
        foreach (self::levels() as $level) {
            $units = Curriculum::units($level, Language::German);
            $this->assertSame(range(1, 12), array_keys($units));
            $titles = [];

            foreach ($units as $unit) {
                $label = $unit->code();
                $titles[] = $unit->title;

                $this->assertInstanceOf(Unit::class, $unit);
                $this->assertSame(Language::German, $unit->language);
                $this->assertStringStartsWith('DE-', $label);
                $this->assertGreaterThanOrEqual(2, count($unit->objectives), $label);
                $this->assertGreaterThanOrEqual(15, count($unit->vocabulary), $label.' vocabulaire');
                $this->assertLessThanOrEqual(25, count($unit->vocabulary), $label.' vocabulaire');
                $this->assertNotEmpty($unit->grammar, $label);
                $this->assertNotEmpty($unit->functions, $label);
                $this->assertNotEmpty($unit->pronunciation, $label);
                $this->assertNotEmpty($unit->spoken, $label);
                $this->assertNotEmpty($unit->pitfalls, $label);
                $this->assertCount(3, $unit->situations, $label);

                foreach ($unit->situations as $situation) {
                    $this->assertSame([], array_diff($situation->tags, Curriculum::TAGS), $label.' thèmes inconnus');
                }
            }

            $this->assertSame($titles, array_unique($titles), 'Titres en double');
        }
    }

    public function test_situations_name_no_foreign_country(): void
    {
        foreach (self::levels() as $level) {
            foreach (Curriculum::units($level, Language::German) as $unit) {
                foreach ($unit->situations as $situation) {
                    $text = $situation->title.' '.$situation->description;

                    foreach (['Allemagne', 'Deutschland', 'Autriche', 'Suisse', 'Berlin', 'Vienne', 'Ghana', 'Accra', 'France', 'Europe', 'Bénin', 'Nigeria'] as $forbidden) {
                        $this->assertDoesNotMatchRegularExpression('/(?<![\p{L}])'.preg_quote($forbidden, '/').'(?![\p{L}])/iu', $text, $unit->code().' '.$forbidden);
                    }

                    $this->assertMatchesRegularExpression('/Lomé|Kara|Kpalimé|Togo|étranger|international|germanophone|visioconférence|aéroport/iu', $text, $unit->code().' '.$situation->title);
                }
            }
        }
    }

    public function test_the_english_curriculum_is_untouched(): void
    {
        $this->assertSame('A1-01', Curriculum::unit(Level::A1, 1)->code());
        $this->assertSame(Language::English, Curriculum::unit(Level::A1, 1)->language);
        $this->assertNotSame(Curriculum::title(Level::A1), Curriculum::title(Level::A1, Language::German));
    }
}
