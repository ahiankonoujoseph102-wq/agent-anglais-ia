<?php

namespace App\Support\Curriculum;

use App\Enums\Language;
use App\Enums\ProgramLessonStatus;
use App\Enums\ProgramStatus;
use App\Models\Attestation;
use App\Models\LevelTest;
use App\Models\Program;
use Illuminate\Support\Facades\DB;

/**
 * Conséquences du bilan oral de fin de niveau.
 * Réussi : attestation, niveau suivant, nouveau programme. Échoué : unités à reprendre.
 */
class LevelProgression
{
    public function __construct(private ProgramBuilder $builder) {}

    /**
     * @param  list<int>  $unitsToReview
     */
    public function record(LevelTest $test, bool $passed, string $feedback, array $unitsToReview = []): ?Attestation
    {
        return DB::transaction(function () use ($test, $passed, $feedback, $unitsToReview) {
            $test->passed = $passed;
            $test->feedback = $feedback;
            $test->units_to_review = $passed ? null : array_values(array_unique(array_map('intval', $unitsToReview)));
            $test->save();

            $program = $test->program;
            $user = $test->user;

            if (! $passed) {
                $this->reopenUnits($program, $test->units_to_review);

                return null;
            }

            // Une attestation par niveau ET par langue (celle du programme).
            $language = $program->language ?? Language::English;
            $attestation = $user->attestations()->where('level', $test->level)->where('language', $language->value)->first()
                ?? tap($user->attestations()->make([
                    'level' => $test->level,
                    'level_test_id' => $test->id,
                    'code' => Attestation::newCode($test->level),
                    'issued_at' => now(),
                ]), fn (Attestation $new) => $new->forceFill(['language' => $language])->save());

            $program->update(['status' => ProgramStatus::Completed, 'is_active' => false]);

            $next = $test->level->next();

            // Niveau suivant : seulement si son programme officiel existe dans cette langue.
            if ($next !== null && ! Curriculum::available($next, $language)) {
                $next = null;
            }

            if ($next !== null) {
                // users.level est le niveau d'ANGLAIS ; une autre langue suit son programme.
                if ($language === Language::English) {
                    $user->level = $next;
                    $user->save();
                }

                // Le programme du niveau suivant reprend les réponses au questionnaire.
                $this->builder->build($user, $next, [
                    'goal' => $program->goal->value,
                    'other_goals' => array_map(fn ($goal) => $goal->value, $program->otherGoals()),
                    'profile' => $program->profile?->value,
                    'occupation' => $program->occupation,
                    'interests' => $program->interests,
                    'study_days' => $program->study_days,
                    'study_time' => $program->study_time,
                    'difficulties' => $program->difficulties,
                ], $language);
            }

            return $attestation;
        });
    }

    /**
     * Les leçons des unités à reprendre redeviennent « à faire » et le calendrier repart.
     *
     * @param  list<int>  $units
     */
    private function reopenUnits(Program $program, array $units): void
    {
        $program->programLessons()
            ->whereIn('unit_number', $units)
            ->update(['status' => ProgramLessonStatus::Pending, 'completed_at' => null]);

        $program->update(['status' => ProgramStatus::Active]);
        $program->reschedule(today()->addDay());
    }
}
