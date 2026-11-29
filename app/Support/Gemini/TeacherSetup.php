<?php

namespace App\Support\Gemini;

use App\Enums\Language;
use App\Enums\Level;
use App\Enums\Skill;
use App\Models\Assessment;
use App\Models\User;
use App\Support\Curriculum\Curriculum;
use App\Support\Curriculum\Unit;
use App\Support\Languages;
use App\Support\LearnerName;
use App\Support\Live\AssessmentVersion;
use App\Support\Live\WorkingTogether;
use App\Support\Teachers\Teacher;
use App\Support\Teachers\Teachers;

/**
 * Construit la configuration de conversation du professeur à partir de
 * config/teacher.php (consignes) et config/services.php (modèle, voix).
 * Professeur (nom, voix) : celui donné, sinon celui de l'apprenant (App\Support\Teachers\Teachers::forUser).
 */
class TeacherSetup
{
    /**
     * Résumé de l'évaluation (fonction record_assessment_result et estimation sans verdict) : en français,
     * adressé directement à l'apprenant avec « vous », jamais à la troisième personne.
     */
    public const FEEDBACK_RULE = 'Two or three sentences in French, written directly TO the learner with "vous" '
        .'(for example: "Vous comprenez bien les questions simples. Travaillez maintenant les verbes au passé."): '
        .'strengths, then what to work on. Never write about the learner in the third person '
        .'(never "l\'apprenant", "il", "elle" or the learner\'s name as a subject).';

    public const RECORD_ASSESSMENT_RESULT = 'record_assessment_result';

    public const END_LESSON = 'end_lesson';

    public const RECORD_LEVEL_TEST_RESULT = 'record_level_test_result';

    /**
     * @return array<string, mixed>
     */
    public static function assessment(User $user, int $minutes, ?string $resumeHandle = null, ?Teacher $teacher = null, Language $language = Language::English): array
    {
        $teacher ??= Teachers::forUser($user);

        return self::setup(
            self::instructions('assessment', $user, $minutes, [], $teacher, $language),
            [[
                'name' => self::RECORD_ASSESSMENT_RESULT,
                'description' => 'Records the learner\'s CEFR level and a short appreciation in French at the end of the assessment.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'level' => [
                            'type' => 'STRING',
                            'enum' => array_column(Level::cases(), 'value'),
                            'description' => 'CEFR level of the learner.',
                        ],
                        'feedback' => [
                            'type' => 'STRING',
                            'description' => self::FEEDBACK_RULE,
                        ],
                        // Mini-leçon personnelle : les vraies erreurs de CET apprenant (App\Http\Controllers\Live\AssessmentController::discovery).
                        'lesson' => [
                            'type' => 'ARRAY',
                            'description' => 'One or two real mistakes of this learner, most useful first; if almost none, one more natural phrase of the next level.',
                            'items' => [
                                'type' => 'OBJECT',
                                'properties' => [
                                    'said' => ['type' => 'STRING', 'description' => 'What the learner said (empty for a new phrase).'],
                                    'correct' => ['type' => 'STRING', 'description' => 'Right or more natural form, in English.'],
                                    'why' => ['type' => 'STRING', 'description' => 'Why, one short French sentence.'],
                                ],
                                'required' => ['correct', 'why'],
                            ],
                        ],
                    ],
                    'required' => ['level', 'feedback'],
                ],
            ]],
            $resumeHandle,
            $teacher,
            language: $language,
        );
    }

    /**
     * @param  string|null  $context  profil, leçon du jour et erreurs (App\Support\Curriculum\LessonContext)
     * @param  int  $session  numéro de la séance parmi celles déjà faites (WorkingTogether::lessonNumber)
     * @return array<string, mixed>
     */
    public static function lesson(User $user, int $minutes, ?string $resumeHandle = null, ?string $context = null, int $session = 1, ?Teacher $teacher = null, Language $language = Language::English): array
    {
        $teacher ??= Teachers::forUser($user);
        $scores = [];

        foreach (Skill::cases() as $skill) {
            $scores[$skill->value] = ['type' => 'INTEGER', 'description' => 'Mark from 1 to 5 ('.$skill->value.').'];
        }

        return self::setup(
            self::instructions('lesson', $user, $minutes, [
                'working_together' => WorkingTogether::lesson($session),
                'context' => $context ?? 'No programme context and no board today (the learner has finished the programme): skip STEP 1 and STEP 2, practise free conversation adapted to the learner\'s level (STEP 3), then STEP 4.',
            ], $teacher, $language),
            [[
                'name' => self::END_LESSON,
                'description' => 'Records the structured report of the lesson before saying goodbye.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'lesson_status' => [
                            'type' => 'STRING',
                            'enum' => ['completed', 'repeat'],
                            'description' => '"completed" if the objectives of today\'s lesson are reached, "repeat" if it must be done again.',
                        ],
                        'summary' => [
                            'type' => 'STRING',
                            'description' => 'Short summary of the lesson in French. Start with the sentence to remember, in English between double quotes, with its meaning in French; then what the learner can now do and the key phrases. It is used for the warm-up of the next lesson.',
                        ],
                        'homework' => [
                            'type' => 'STRING',
                            'description' => 'One small homework, in French: something to prepare and SAY at the start of the next lesson (never only written).',
                        ],
                        'errors' => [
                            'type' => 'ARRAY',
                            'description' => 'New mistakes made by the learner today.',
                            'items' => [
                                'type' => 'OBJECT',
                                'properties' => [
                                    'wrong' => ['type' => 'STRING', 'description' => 'What the learner said.'],
                                    'correct' => ['type' => 'STRING', 'description' => 'The correct form.'],
                                    'explanation' => ['type' => 'STRING', 'description' => 'Very short explanation in French.'],
                                ],
                                'required' => ['wrong', 'correct'],
                            ],
                        ],
                        'reviewed_errors' => [
                            'type' => 'ARRAY',
                            'description' => 'Errors from "ERRORS TO REVIEW" checked today.',
                            'items' => [
                                'type' => 'OBJECT',
                                'properties' => [
                                    'id' => ['type' => 'INTEGER', 'description' => 'Error id given in the instructions.'],
                                    'corrected' => ['type' => 'BOOLEAN', 'description' => 'True if the learner said it correctly today.'],
                                ],
                                'required' => ['id', 'corrected'],
                            ],
                        ],
                        'scores' => [
                            'type' => 'OBJECT',
                            'description' => 'Marks from 1 (very weak) to 5 (excellent) for the learner\'s level.',
                            'properties' => $scores,
                            'required' => array_keys($scores),
                        ],
                    ],
                    'required' => ['lesson_status', 'summary', 'homework', 'scores'],
                ],
            ]],
            $resumeHandle,
            $teacher,
            self::paceLevel('lesson', $user, $language),
            'lesson',
            $language,
        );
    }

    /**
     * Séance « Mes cours » : Teacher Joe aide l'apprenant sur une leçon qu'il a apportée. Aucune
     * fonction à appeler (pas de bilan) : la séance s'arrête au temps, par « Terminer » ou à la fermeture de la page.
     *
     * @param  string  $lesson  contenu de la leçon (App\Models\CourseLesson::promptContext), donnée et non consigne
     * @param  int  $session  numéro de la séance « Mes cours » parmi celles déjà faites (WorkingTogether::courseNumber)
     * @return array<string, mixed>
     */
    public static function course(User $user, int $minutes, string $lesson, ?string $resumeHandle = null, int $session = 1, ?Teacher $teacher = null, Language $language = Language::English): array
    {
        $teacher ??= Teachers::forUser($user);

        return self::setup(
            self::instructions('course', $user, $minutes, [
                'working_together' => WorkingTogether::course($session),
                'lesson' => $lesson,
            ], $teacher, $language),
            [],
            $resumeHandle,
            $teacher,
            self::paceLevel('course', $user, $language),
            'course',
            $language,
        );
    }

    /**
     * Essai de 30 secondes de l'administrateur (diagnostic) : même personnage, aucune fonction.
     *
     * @return array<string, mixed>
     */
    public static function trial(User $user, ?Teacher $teacher = null): array
    {
        $teacher ??= Teachers::forUser($user);

        return self::setup(self::instructions('trial', $user, 1, [], $teacher), [], null, $teacher);
    }

    /**
     * Bilan oral de fin de niveau.
     *
     * @return array<string, mixed>
     */
    public static function levelTest(User $user, Level $level, int $minutes, ?string $resumeHandle = null, ?Teacher $teacher = null, Language $language = Language::English): array
    {
        $teacher ??= Teachers::forUser($user);
        $units = array_map(
            fn (Unit $unit) => sprintf('%d. %s — grammar: %s', $unit->number, $unit->title, implode(' / ', $unit->grammar)),
            Curriculum::units($level, $language),
        );

        return self::setup(
            self::instructions('level_test', $user, $minutes, ['level' => $level->value, 'units' => implode("\n", $units)], $teacher, $language),
            [[
                'name' => self::RECORD_LEVEL_TEST_RESULT,
                'description' => 'Records the result of the end-of-level oral test.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'passed' => ['type' => 'BOOLEAN', 'description' => 'True if the learner has the level.'],
                        'feedback' => ['type' => 'STRING', 'description' => 'Short feedback in French, addressed to the learner with "vous": one or two strengths and one or two points to improve, each with an example really heard in the test.'],
                        'units_to_review' => [
                            'type' => 'ARRAY',
                            'description' => 'If failed: numbers (1 to 12) of the units where the difficulties were heard, to work on again.',
                            'items' => ['type' => 'INTEGER'],
                        ],
                    ],
                    'required' => ['passed', 'feedback'],
                ],
            ]],
            $resumeHandle,
            $teacher,
            self::paceLevel('level_test', $user, $language),
            null,
            $language,
        );
    }

    /**
     * Indication envoyée au professeur pendant la conversation (config teacher.cues).
     *
     * @param  array<string, int|string>  $replace
     */
    public static function cue(string $key, array $replace = []): string
    {
        return self::fill((string) config("teacher.cues.{$key}"), $replace + ['closing' => (string) config('platform.assessment.closing_phrase'), 'duration_note' => '', 'welcome_note' => '', 'followup_note' => '', 'platform' => (string) config('platform.name')] + self::phasePhrases() + self::sessionEndPhrases());
    }

    /**
     * Phrases de la fin de séance (platform.live.session_end), comme marqueurs :announce_phrase, :stop_phrase, :closing_phrase.
     *
     * @return array<string, string>
     */
    private static function sessionEndPhrases(): array
    {
        return [
            'announce_phrase' => (string) config('platform.live.session_end.announce_phrase'),
            'stop_phrase' => (string) config('platform.live.session_end.stop_phrase'),
            'closing_phrase' => (string) config('platform.live.session_end.closing_phrase'),
            'find_note' => (string) config('platform.lessons.find_note'),
        ];
    }

    /**
     * Phrases de passage de la séance du jour (platform.lessons.phase_phrases), comme marqueurs :practice_phrase…
     *
     * @return array<string, string>
     */
    private static function phasePhrases(): array
    {
        $phrases = [];

        foreach ((array) config('platform.lessons.phase_phrases') as $phase => $phrase) {
            $phrases[$phase.'_phrase'] = (string) $phrase;
        }

        return $phrases;
    }

    /**
     * Règle de débit (config teacher.pace) avec la ligne du niveau de l'élève ; évaluation gratuite : niveau inconnu
     * (commencer lentement, puis s'adapter aux réponses).
     */
    public static function pace(string $kind, User $user, Language $language = Language::English): string
    {
        $level = self::paceLevel($kind, $user, $language);

        return str_replace(':level_pace', (string) config("teacher.pace.levels.{$level}", config('teacher.pace.levels.unknown')), trim((string) config('teacher.pace.rules')));
    }

    /**
     * Niveau qui règle le débit (consignes et vitesse de la voix chez OpenAI) : « unknown » pendant l'évaluation.
     */
    public static function paceLevel(string $kind, User $user, Language $language = Language::English): string
    {
        if ($kind === 'assessment') {
            return 'unknown';
        }

        return ($language === Language::English ? $user->level : Languages::levelFor($user, $language))?->value ?? 'unknown';
    }

    /**
     * Consignes complètes : personnage + niveau + déroulé propre à la conversation.
     */
    /**
     * @param  array<string, int|string>  $extra  marqueurs supplémentaires (:context, :units…)
     */
    public static function instructions(string $kind, User $user, int $minutes, array $extra = [], ?Teacher $teacher = null, Language $language = Language::English): string
    {
        $teacher ??= Teachers::forUser($user);
        // Anglais : users.level, exactement comme avant ; autre langue : niveau de l'élève dans cette langue.
        $level = ($language === Language::English ? $user->level : Languages::levelFor($user, $language))?->value ?? 'unknown';
        $other = $language === Language::English ? null : (array) config("teacher.languages.{$language->value}", []);

        $text = implode("\n\n", array_filter([
            trim((string) config('teacher.persona')),
            // Autre langue que l'anglais (allemand) : langue enseignée, juste après le personnage.
            $other === null ? '' : trim((string) ($other['override'] ?? '')),
            // Personnalité propre au professeur (Teacher Rose : féminin en français) ; Teacher Joe : rien.
            $teacher->personality(),
            // Débit selon le niveau (seule règle de débit), toutes les conversations, chez les deux fournisseurs.
            self::pace($kind, $user, $language),
            // L'évaluation gratuite et « Mes cours » ont leurs propres règles de langue ; la séance du jour a les siennes
            // (anglais d'abord, teacher.lesson_language, insérées par le marqueur :language de teacher.lesson).
            in_array($kind, ['assessment', 'course', 'lesson'], true) ? '' : (string) config("teacher.level_guidance.{$level}", ''),
            // Savoir-faire d'un vrai professeur : séance orale quotidienne et « Mes cours » seulement.
            in_array($kind, ['lesson', 'course'], true) ? trim((string) config('teacher.coaching')) : '',
            // Façon de corriger : faire chercher, puis donner la bonne forme, puis faire redire (même périmètre).
            in_array($kind, ['lesson', 'course'], true) ? trim((string) config('teacher.correction')) : '',
            // Écoute active (résumé de la réponse, une ou deux corrections importantes, question liée) : séance
            // quotidienne, « Mes cours » et bilan de niveau ; l'évaluation gratuite a sa propre règle, plus courte.
            in_array($kind, ['lesson', 'course', 'level_test'], true) ? trim((string) config('teacher.listening')) : '',
            // Anglais américain, toutes les conversations (aucun réglage d'accent chez les fournisseurs : voir config/teacher.php).
            $other === null ? trim((string) config('teacher.american_english')) : trim((string) ($other['variety'] ?? '')),
            // Évaluation : nouvelle version pour les apprenants désignés par l'interrupteur des Réglages.
            trim((string) config('teacher.'.($kind === 'assessment' && AssessmentVersion::isNewFor($user) ? 'assessment_new' : $kind))),
            // Fin de la séance du jour et de « Mes cours » : annonce d'une minute, puis UNE conclusion (session-closing.js).
            in_array($kind, ['lesson', 'course'], true) ? trim((string) config('teacher.session_end')) : '',
            trim((string) config('teacher.site_help')),
            // Conseiller honnête : prix réels, objections, WhatsApp seulement pour un vrai problème (pas l'essai du diagnostic).
            $kind === 'trial' ? '' : trim((string) config('teacher.advisor')),
        ]));

        $text = self::fill($text, $extra + [
            'platform' => config('platform.name'),
            'teacher' => $teacher->name(),
            'virtual_teacher' => $teacher->virtualTeacher(),
            'founder' => (string) config('platform.founder.name'),
            'speaking_voice' => (string) config('teacher.speaking_voice'),
            // Prénom seulement, jamais un nom de rôle (« Administrateur ») : sinon le professeur salue sans nom.
            'name' => LearnerName::first($user) ?? 'The learner',
            // Évaluation : le nom est TOUJOURS la première question (règle du fondateur), jamais dans la salutation.
            'name_line' => ($first = LearnerName::first($user)) !== null
                ? ($kind === 'assessment'
                    ? 'The name on the learner\'s account is "'.$first.'", but in this assessment you never greet them by name: you ask "What\'s your name?" first, then use the name they give.'
                    : 'The learner\'s first name is "'.$first.'": use it to greet them (never a family name, never another name).')
                : 'You do not know the learner\'s first name: greet them warmly WITHOUT a name, and never call them by a role or account word ("Administrateur", "Admin", "Assistant", "Élève", "User").',
            'level' => $level,
            'minutes' => $minutes,
            'warning' => (int) config('platform.lessons.warning_minutes_before_end'),
            // « Comment travailler avec moi » : accueil des premières séances (sinon première séance par défaut).
            'working_together' => $kind === 'course' ? WorkingTogether::course(1) : WorkingTogether::lesson(1),
            // « Mes cours » : pratique et exercices en anglais d'abord à partir de B1 ; A1, A2 et niveau inconnu : français en filet de sécurité.
            'course_practice' => (string) config('teacher.course_practice.'.(in_array($level, ['unknown', 'A1', 'A2'], true) ? 'beginner' : 'confident')),
            // Fin de l'évaluation : questions libres, conclusion et sa phrase fixe.
            'questions_minutes' => (int) ceil(Assessment::afterVerdictSeconds() / 60),
            'discovery_intro' => (string) config('platform.assessment.discovery_intro'),
            'max_questions' => (int) config('platform.assessment.questions_max'),
            'closing' => (string) config('platform.assessment.closing_phrase'),
            // Séance du jour : langue d'enseignement selon le niveau et phrases de passage d'un temps à l'autre.
            'language' => trim(config('teacher.lesson_language.common')."\n".config("teacher.lesson_language.{$level}", '')),
        ] + self::phasePhrases() + self::sessionEndPhrases() + PlanFacts::replacements($kind));

        // Ajoutés APRÈS le remplacement des marqueurs : le nom de l'apprenant n'est jamais relu comme un marqueur.
        return implode("\n\n", [
            $text,
            "SITE GUIDE (in French)\n".SiteGuide::text($kind, $teacher),
            "LEARNER STATUS (in French)\n".LearnerSituation::describe($user, $kind),
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $functions
     * @return array<string, mixed>
     */
    private static function setup(string $instructions, array $functions, ?string $resumeHandle, Teacher $teacher, string $paceLevel = 'unknown', ?string $kind = null, Language $language = Language::English): array
    {
        // Pas de fonction d'expression (set_expression) : les appels de fonction de l'API Live sont
        // synchrones, le modèle s'arrête puis reprend la parole et répète sa dernière phrase. Les
        // expressions du professeur 3D sont déduites de ses paroles dans le navigateur (teacher-cues.js).

        $generationConfig = ['responseModalities' => ['AUDIO']];

        // Voix du professeur (Teacher Joe : choisie dans « Essai des voix », sinon GEMINI_VOICE_NAME).
        if (filled($voice = $teacher->geminiVoice())) {
            $generationConfig['speechConfig'] = [
                'voiceConfig' => ['prebuiltVoiceConfig' => ['voiceName' => $voice]],
            ];
        }

        return array_filter([
            'model' => 'models/'.config('services.gemini.live_model'),
            'generationConfig' => $generationConfig,
            'systemInstruction' => ['parts' => [['text' => $instructions]]],
            // Séance sans bilan (« Mes cours ») : aucune fonction déclarée.
            'tools' => $functions === [] ? null : [['functionDeclarations' => $functions]],
            'realtimeInputConfig' => self::realtimeInputConfig($paceLevel),
            // Sous-titres : transcription de ce que dit l'apprenant et le professeur.
            // Reconnaissance limitée aux langues de l'élève (anglais, français) : sans cela, des phrases d'élèves
            // étaient reconnues en espagnol, en portugais, en hindi ou en coréen, et le professeur y répondait.
            'inputAudioTranscription' => self::transcriptionLanguages($language) === [] ? (object) [] : ['languageCodes' => self::transcriptionLanguages($language)],
            'outputAudioTranscription' => (object) [],
            // Au-delà d'environ 15 min d'audio, la fenêtre de contexte doit glisser ; pour la séance du jour et
            // « Mes cours », elle glisse plus tôt (contextWindow), car tout le contexte est refacturé à chaque réponse.
            'contextWindowCompression' => self::contextWindow($instructions, $kind),
            // Permet de reprendre la conversation sur une nouvelle connexion.
            'sessionResumption' => filled($resumeHandle) ? ['handle' => $resumeHandle] : (object) [],
        ], fn ($value) => $value !== null);
    }

    /**
     * Fenêtre de contexte : Gemini Live refacture à CHAQUE réponse tout le contexte (consignes + audio déjà échangé,
     * environ 25 jetons par seconde de conversation). Pour la séance du jour et « Mes cours », l'audio gardé est borné
     * (services.gemini.context_window.audio_tokens, environ 8 minutes d'échange) : au-delà, les plus anciens échanges
     * glissent hors du contexte, les consignes (leçon du jour, tableau, erreurs à revoir) restent toujours. L'évaluation
     * et le bilan de niveau gardent tout : leur verdict dépend de toute la conversation.
     *
     * @return array<string, mixed>
     */
    public static function contextWindow(string $instructions, ?string $kind): array
    {
        $audio = (int) config('services.gemini.context_window.audio_tokens', 0);

        if ($audio <= 0 || ! in_array($kind, (array) config('services.gemini.context_window.kinds', []), true)) {
            return ['slidingWindow' => (object) []];
        }

        // Estimation large des consignes (3 caractères par jeton) : la fenêtre n'est jamais plus petite que prévu.
        $instructionTokens = (int) ceil(mb_strlen($instructions) / 3);
        $trigger = min(128_000, max(5_000, $instructionTokens + $audio));

        return [
            'triggerTokens' => $trigger,
            'slidingWindow' => ['targetTokens' => max(2_500, $trigger - intdiv($audio, 2))],
        ];
    }

    /**
     * Langues de la reconnaissance de la voix de l'élève (codes BCP-47, services.gemini.transcription_languages).
     *
     * @return list<string>
     */
    public static function transcriptionLanguages(Language $language = Language::English): array
    {
        if ($language !== Language::English) {
            return array_values((array) config("teacher.languages.{$language->value}.transcription", []));
        }

        return array_values(array_filter((array) config('services.gemini.transcription_languages', []), fn ($code) => is_string($code) && preg_match('/^[a-z]{2,3}(-[A-Z]{2})?$/', $code)));
    }

    /**
     * Silence attendu avant de considérer que l'élève a fini de parler (services.live.silence_ms), selon le niveau.
     */
    public static function silenceMs(string $paceLevel): int
    {
        $silence = (array) config('services.live.silence_ms');

        return max(300, (int) ($silence[$paceLevel] ?? $silence['default'] ?? 800));
    }

    /**
     * Détection de la parole de l'apprenant par Google (config services.gemini.activity_detection).
     * Le professeur peut toujours être interrompu par une vraie prise de parole
     * (bouton « Interrompre le professeur ») : le navigateur coupe le micro pendant sa voix.
     *
     * @return array<string, mixed>
     */
    private static function realtimeInputConfig(string $paceLevel): array
    {
        $detection = config('services.gemini.activity_detection');

        return [
            'automaticActivityDetection' => [
                'disabled' => false,
                'startOfSpeechSensitivity' => $detection['start_sensitivity'],
                'endOfSpeechSensitivity' => $detection['end_sensitivity'],
                'prefixPaddingMs' => (int) $detection['prefix_padding_ms'],
                'silenceDurationMs' => self::silenceMs($paceLevel),
            ],
            'activityHandling' => 'START_OF_ACTIVITY_INTERRUPTS',
        ];
    }

    /**
     * @param  array<string, int|string>  $replace
     */
    private static function fill(string $text, array $replace): string
    {
        $pairs = [];

        foreach ($replace as $key => $value) {
            $pairs[':'.$key] = (string) $value;
        }

        // strtr remplace en une seule passe, les marqueurs les plus longs d'abord.
        return strtr($text, $pairs);
    }
}
