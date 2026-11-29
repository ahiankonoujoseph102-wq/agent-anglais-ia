<?php

namespace App\Http\Controllers\Live;

use App\Enums\Language;
use App\Enums\LessonStatus;
use App\Enums\Level;
use App\Enums\ProgramStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Live\ConnectRequest;
use App\Http\Requests\Live\LessonReportRequest;
use App\Http\Requests\Live\SignalRequest;
use App\Models\Lesson;
use App\Models\ProgramLesson;
use App\Models\User;
use App\Support\Curriculum\LessonBoards;
use App\Support\Curriculum\LessonContext;
use App\Support\Curriculum\LessonPlan;
use App\Support\Curriculum\LessonReport;
use App\Support\Curriculum\SpacedReview;
use App\Support\DailyTime;
use App\Support\Gemini\GeminiUnavailable;
use App\Support\Gemini\LiveConnection;
use App\Support\Gemini\TeacherSetup;
use App\Support\Live\LessonRejoin;
use App\Support\Live\LiveEarlyEnd;
use App\Support\Live\LivePage;
use App\Support\Live\SessionEnd;
use App\Support\Live\WorkingTogether;
use App\Support\Reminders\LessonReminders;
use App\Support\Reviews\ReviewAsk;
use App\Support\Reviews\TimeBonuses;
use App\Support\SessionRecording;
use App\Support\Teachers\Teacher;
use App\Support\Teachers\Teachers;
use App\Support\Text\TextProviders;
use App\Support\Trial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Throwable;

/**
 * La séance du jour des abonnés, limitée au temps restant du jour de leur formule (partagé avec « Mes cours »).
 */
class LessonController extends Controller
{
    private const NO_SUBSCRIPTION = 'Votre abonnement n\'est pas actif : choisissez une formule pour suivre vos séances.';

    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        // Une séance commencée va jusqu'à sa fin, même si l'accès (provisoire) s'arrête entre-temps.
        $lesson = $this->openLesson($user);

        if ($user->activeSubscription === null && $lesson === null) {
            return $this->toPayment($user);
        }

        if ($gate = $this->programGate($user)) {
            return redirect($gate['url'])->with('status', $gate['message']);
        }
        $remaining = $lesson?->remainingSeconds() ?? $user->remainingSecondsToday();

        // Moins de 2 minutes dans le temps du jour (partagé avec « Mes cours ») : pas de nouvelle séance.
        if ($lesson === null && $remaining < DailyTime::minStartSeconds()) {
            return to_route('dashboard')->with('status', DailyTime::EXHAUSTED);
        }

        $board = $this->board($user, $lesson);
        // Professeur de la séance reprise, sinon celui de l'apprenant (« Mon espace »).
        $teacher = $lesson?->teacher() ?? Teachers::forUser($user);

        return view('live.session', [
            'mode' => 'lesson',
            'teacher' => $teacher,
            // « Changer » de professeur : seulement avant une séance pas encore commencée.
            'switchBack' => $lesson === null ? '/seance' : null,
            // Phrases utiles dépliées aux premières séances, repliées ensuite.
            'usefulPhrasesOpen' => WorkingTogether::isFirst(WorkingTogether::lessonNumber($user, $lesson)),
            'title' => $user->studyLanguage() === Language::English ? 'Ma séance du jour' : 'Ma séance du jour d\''.$user->studyLanguage()->label(),
            // UNE ligne courte sous « Commencer » ; le détail est replié sous « Avant de commencer ».
            'intro' => DailyTime::remainingSentence($remaining),
            'introMore' => 'Ce temps du jour est partagé avec « Mes cours ». '.$teacher->name().' vous annoncera la durée au début, puis vous préviendra quand la fin approche.',
            'remainingSeconds' => $remaining,
            'board' => $board,
            // Abonné payant sans adresse e-mail : champ montré sur l'écran de la séance (le professeur la demande).
            'askEmail' => LessonReminders::needsEmail($user),
            // Traductions du tableau : visibles en A1 et A2, discrètes en B1, masquées ensuite.
            'boardTranslations' => match ($user->activeProgram()->first()?->level ?? $user->level) {
                Level::A1, Level::A2, null => 'show',
                Level::B1 => 'discreet',
                default => 'hidden',
            },
            'urls' => [
                'connect' => route('lesson.connect'),
                'signal' => route('lesson.signal'),
                'finish' => route('lesson.finish'),
                'result' => route('lesson.report'),
                'done' => route('dashboard'),
            ],
        ]);
    }

    /**
     * Verrou commun à la séance orale et à « Mes cours » : deux ouvertures en même temps ne prennent
     * jamais plus que le temps du jour.
     */
    public static function connectLockKey(User $user): string
    {
        return 'live-connect:'.$user->id;
    }

    public function connect(ConnectRequest $request, LiveConnection $live): JsonResponse
    {
        $lock = Cache::lock(self::connectLockKey($request->user()), 20);

        if (! $lock->get()) {
            return $this->refuse('Une connexion est déjà en cours. Patientez un instant, puis réessayez.', 429);
        }

        try {
            return $this->start($request, $live);
        } finally {
            $lock->release();
        }
    }

    private function start(ConnectRequest $request, LiveConnection $live): JsonResponse
    {
        $user = $request->user();
        $subscription = $user->activeSubscription;
        // Renouvellement du jeton d'une séance commencée : jamais refusé pour l'abonnement,
        // la séance n'est pas coupée brutalement. Aucune NOUVELLE séance sans accès.
        $lesson = $this->openLesson($user);

        if ($subscription === null && $lesson === null) {
            return $this->refuse(self::NO_SUBSCRIPTION, 403);
        }

        if ($gate = $this->programGate($user)) {
            return $this->refuse($gate['message'], 409);
        }

        if ($lesson !== null && ! $lesson->canConnectAgain()) {
            return $this->refuse('Trop de reconnexions pour cette séance. Rechargez la page pour en commencer une nouvelle.', 429);
        }

        // Une séance ouverte est reprise ; sinon on en commence une avec le temps restant du jour.
        $allowedSeconds = $lesson?->allowed_seconds ?? (int) $user->remainingSecondsToday();

        if ($lesson === null && $allowedSeconds < DailyTime::minStartSeconds()) {
            return $this->refuse(DailyTime::EXHAUSTED, 403);
        }

        // Nouvelle séance : les minutes offertes pas encore utilisées sont attachées à aujourd'hui.
        if ($lesson === null) {
            TimeBonuses::pin($user);
        }

        $deadline = $lesson?->deadline() ?? now()->addSeconds($allowedSeconds);
        // La leçon du programme : celle de la séance reprise, sinon la prochaine à faire.
        $program = $user->activeProgram()->first();
        $programLesson = $lesson?->programLesson ?? $program?->currentLesson()->first();
        $programLesson?->setRelation('program', $program);

        $minutes = (int) ceil($allowedSeconds / 60);
        $plan = LessonPlan::for($program?->level ?? $user->level, $minutes);
        // Professeur de la séance reprise (sa voix ne change jamais en cours de séance), sinon celui de l'apprenant.
        $teacher = $lesson?->teacher() ?? Teachers::forUser($user);
        // Langue de la séance reprise, sinon celle que l'élève étudie (« Mon espace »).
        $language = $lesson?->language ?? $user->studyLanguage();
        $setup = TeacherSetup::lesson($user, $minutes, $request->handle(), $this->context($user, $programLesson, $plan),
            WorkingTogether::lessonNumber($user, $lesson), $teacher, $language);

        try {
            $token = $live->request($setup, $deadline, $lesson, $request->failedProvider(), exhausted: $request->exhaustedProvider());
        } catch (GeminiUnavailable $e) {
            report($e);

            return $this->refuse($e->userMessage(), 503, quota: $e->quotaExceeded);
        }

        $resumed = $lesson !== null;

        $lesson ??= tap($user->lessons()->make([
            'subscription_id' => $subscription->id,
            'program_id' => $program?->id,
            'program_lesson_id' => $programLesson?->id,
            'date' => today(),
            'allowed_seconds' => $allowedSeconds,
            'started_at' => now(),
            'status' => LessonStatus::InProgress,
            'teacher' => $teacher->key,
        ]), fn (Lesson $new) => $new->forceFill(['language' => $language])->save());

        $warningMinutes = (int) config('platform.lessons.warning_minutes_before_end');

        // Séance reprise (page rouverte, ou même leçon après une séance interrompue aujourd'hui) : le professeur
        // continue là où on s'était arrêté, jamais un nouveau début de leçon.
        $minutesLeft = $resumed ? max(1, (int) ceil($lesson->remainingSeconds() / 60)) : $minutes;
        $rejoin = LessonRejoin::cue(LessonRejoin::previous($user, $resumed ? $lesson : null, $programLesson), $minutesLeft);

        return response()->json($live->attach($lesson, $token, $setup, [
            'start' => $rejoin ?? TeacherSetup::cue('lesson_start', [
                'minutes' => $minutes,
                'duration_note' => self::durationNote($minutes, $subscription?->daily_minutes ?? $minutes),
                'welcome_note' => match (true) {
                    self::isFirstPaidLesson($lesson) => TeacherSetup::cue('first_paid_lesson'),
                    // Séance d'essai gratuite : le professeur la présente en deux phrases (cours, tableau, « Mes cours »).
                    (bool) $lesson->subscription?->isTrial() && ! $resumed => TeacherSetup::cue('trial_lesson', ['minutes' => Trial::minutes()]),
                    default => '',
                }.($resumed ? '' : self::firstLessonTips($user, $lesson)),
                // Passage de relais : APRÈS l'échange de salutations (partie « continuité » de l'échauffement).
                'handoff_note' => self::handoffNote($user, $lesson, $teacher).'.',
                // Suivi de l'élève payant, en français et avant l'échauffement : e-mail à ajouter, programme peu suivi.
                'followup_note' => $resumed ? '' : LessonReminders::sessionNote($user),
            ]),
            'email_saved' => TeacherSetup::cue('email_saved'),
            'resume' => TeacherSetup::cue('resume'),
            'warning' => TeacherSetup::cue('lesson_warning', ['remaining' => $warningMinutes]),
            // Séance en quatre temps : reprise selon l'étape en cours, et une seule relance douce vers la conversation.
            'resume_phases' => self::phaseCues('lesson_resume'),
            'pause_phases' => self::phaseCues('lesson_pause_resume'),
            'conversation' => TeacherSetup::cue('lesson_conversation'),
            // Bilan ou au revoir bien avant l'heure : retour à l'étape prévue (« :left » = minutes restantes, navigateur).
            'too_early' => self::phaseCues('lesson_too_early'),
        ], $warningMinutes * 60, $resumed) + [
            // Écran : étape en cours d'après les phrases de passage du professeur, sinon d'après le temps écoulé.
            'phases' => [
                'phrases' => (array) config('platform.lessons.phase_phrases'),
                'starts' => LessonPlan::starts($plan),
                'merged' => $plan['merged'],
                // Au revoir dit bien avant le bilan : le navigateur ramène le professeur à la leçon.
                'endings' => (array) config('platform.lessons.early_endings'),
                // Durée accordée à la séance : temps écoulé = durée − temps restant.
                'total' => $lesson->allowed_seconds,
            ],
            // Fin de séance : annonce d'une minute, puis UNE conclusion, d'après le temps restant.
            // Sans avis encore laissé : une phrase pour inviter à donner son avis, à chaque séance.
            // Séance d'essai : l'invitation à choisir une formule, puis celle à donner son avis.
            'session_end' => SessionEnd::client('lesson', (int) $lesson->allowed_seconds, ($lesson->subscription?->isTrial()
                ? TeacherSetup::cue('trial_conclude')
                : '').ReviewAsk::note($user)),
        ]);
    }

    public function signal(SignalRequest $request): JsonResponse
    {
        $lesson = $this->latestLesson($request->user());

        if ($refusal = LivePage::refusal($lesson)) {
            return $refusal;
        }

        $lesson->recordSignal($request->inputTokens(), $request->outputTokens(), $request->connected(), $request->tokenDetails(), $request->lostSeconds());
        $active = $lesson->closeIfOver();

        return response()->json([
            'active' => $active,
            'remaining_seconds' => $lesson->remainingSeconds(),
        ]);
    }

    /**
     * Bilan et devoir transmis par le professeur (fonction « end_lesson »).
     */
    public function report(LessonReportRequest $request): JsonResponse
    {
        $lesson = $this->latestLesson($request->user());

        if ($refusal = LivePage::refusal($lesson)) {
            return $refusal;
        }

        // Un seul bilan par séance, envoyé pendant la séance ou juste après sa fin.
        if ($lesson->reported_at !== null || ($lesson->ended_at !== null && $lesson->ended_at->lt(now()->subMinutes(5)))) {
            return $this->refuse('Le bilan de cette séance est déjà enregistré.', 409);
        }

        // Bilan demandé trop tôt (le professeur avait parcouru la leçon trop vite) : la PREMIÈRE fois, rien n'est
        // enregistré et le professeur reprend la séance ; une seconde demande (l'élève veut vraiment arrêter) est
        // acceptée.
        if ($early = LiveEarlyEnd::lesson($lesson)) {
            return response()->json($early);
        }

        LessonReport::record($lesson, $request->validated());
        $this->prepareNextBoard($request->user());

        return response()->json([
            'saved' => true,
            'outcome' => $lesson->outcome,
            'program_status' => $lesson->programLesson?->program->status->value,
        ]);
    }

    public function finish(SignalRequest $request): JsonResponse
    {
        $lesson = $this->latestLesson($request->user());

        if ($refusal = LivePage::refusal($lesson)) {
            return $refusal;
        }

        $lesson->recordSignal($request->inputTokens(), $request->outputTokens(), null, $request->tokenDetails());

        if ($lesson->closeIfOver()) {
            $lesson->finish(now());
        }

        $this->prepareNextBoard($request->user());

        return response()->json(['status' => $lesson->status->label()]);
    }

    /**
     * Séance plus courte que le temps du jour de la formule (une partie est déjà prise aujourd'hui) : le professeur
     * le dit, pour que la durée annoncée ne surprenne pas (« 7 minutes » un jour, « 15 minutes » le lendemain).
     */
    private static function durationNote(int $minutes, int $dailyMinutes): string
    {
        return $minutes < $dailyMinutes
            ? ', and add in French: « C\'est le temps qu\'il vous reste aujourd\'hui. »'
            : '';
    }

    /**
     * Première séance d'une formule PAYÉE (ni accès offert, ni mois d'ambassadeur) : Teacher Joe félicite et remercie
     * en une phrase, puis dit en deux phrases comment se passe la séance. Une seule fois par formule : une séance
     * déjà tenue (au moins held_seconds) sur cette formule l'arrête ; un renouvellement est une nouvelle formule.
     */
    /**
     * Passage de relais : la dernière séance tenue l'a été avec l'autre professeur (Teacher Joe ↔ Teacher Rose). Le
     * nouveau professeur, après l'échange de salutations, fait un court rapport de cette séance (résumé, erreurs à
     * revoir) et pose une ou deux questions, une à la fois. Rien sans séance précédente, avec le même professeur, ou sans rien à rapporter.
     */
    /**
     * Aux premières séances du jour (« comment travailler avec moi »), en français : la transcription à l'écran (lire en
     * écoutant), puis « Enregistrer ma séance » (réécouter la séance pour réviser). Rien ensuite (l'écran les montre).
     */
    private static function firstLessonTips(User $user, Lesson $lesson): string
    {
        if (! WorkingTogether::isFirst(WorkingTogether::lessonNumber($user, $lesson))) {
            return '';
        }

        return TeacherSetup::cue('transcript_tip').(SessionRecording::enabled('lesson') ? TeacherSetup::cue('recording_tip') : '');
    }

    private static function handoffNote(User $user, Lesson $lesson, Teacher $teacher): string
    {
        $last = $user->lessons()
            ->whereKeyNot($lesson->id)
            ->where('used_seconds', '>=', WorkingTogether::heldSeconds())
            ->latest('id')
            ->first();

        if ($last === null || $last->teacher()->key === $teacher->key) {
            return '';
        }

        $report = $user->lessons()->whereKeyNot($lesson->id)->whereNotNull('reported_at')->whereNotNull('summary')->exists()
            || $user->openErrors()->exists();

        return $report ? TeacherSetup::cue('handoff', ['previous' => $last->teacher()->name()]) : '';
    }

    private static function isFirstPaidLesson(Lesson $lesson): bool
    {
        $subscription = $lesson->subscription;

        if ($subscription === null || $subscription->granted_days !== null || $subscription->ambassador_id !== null) {
            return false;
        }

        return ! Lesson::query()
            ->where('subscription_id', $subscription->id)
            ->whereKeyNot($lesson->id)
            ->where('used_seconds', '>=', WorkingTogether::heldSeconds())
            ->exists();
    }

    /**
     * Avant les séances : un programme personnel, et pas de bilan de niveau en attente.
     * Après le programme C2 validé, les séances restent possibles en conversation libre.
     *
     * @return array{url: string, message: string}|null
     */
    private function programGate(User $user): ?array
    {
        $program = $user->activeProgram()->first();

        if ($program === null) {
            if ($user->attestations()->where('level', Level::C2)->where('language', $user->studyLanguage()->value)->exists()) {
                return null;
            }

            return ['url' => route('program.questionnaire', 1), 'message' => 'Avant votre première séance, construisons ensemble votre programme personnel.'];
        }

        if ($program->status === ProgramStatus::LevelTestDue) {
            return ['url' => route('level-test.show'), 'message' => 'Vous avez terminé les 12 unités : passez d\'abord votre bilan de fin de niveau.'];
        }

        return null;
    }

    /**
     * Consignes de la séance : profil, leçon du jour, séance précédente, erreurs à revoir.
     */
    private function context(User $user, ?ProgramLesson $programLesson, array $plan): ?string
    {
        if ($programLesson === null) {
            return null;
        }

        $previous = $user->lessons()->whereNotNull('reported_at')->latest('id')->first();
        $errors = $user->openErrors()->limit((int) config('program.errors_per_lesson'))->get();

        // Tableau déjà préparé, sinon celui de secours : jamais de préparation au moment de la connexion.
        return LessonContext::describe($user, $programLesson->program, $programLesson, $previous, $errors,
            LessonBoards::for($programLesson, $programLesson->program), $plan,
            SpacedReview::phrases($user, $programLesson->program, $programLesson));
    }

    /**
     * Une indication par étape de la séance (reprise après une coupure ou une pause).
     *
     * @return array<string, string>
     */
    private static function phaseCues(string $key): array
    {
        $names = [
            'lesson' => 'STEP 1 (lesson: teaching the board)',
            'practice' => 'STEP 2 (guided practice)',
            'conversation' => 'STEP 3 (conversation: the role play)',
            'summary' => 'STEP 4 (summary)',
        ];

        return array_map(fn (string $name) => TeacherSetup::cue($key, ['phase' => $name]), $names);
    }

    /**
     * Tableau de la leçon du jour (celle de la séance reprise, sinon la prochaine à faire). S'il n'est pas encore
     * prêt, il est préparé ici avec un délai court (jamais à la connexion) ; sinon, tableau de secours du programme.
     *
     * @return array<string, mixed>|null
     */
    private function board(User $user, ?Lesson $lesson): ?array
    {
        $program = $user->activeProgram()->first();
        $programLesson = $lesson?->programLesson ?? $program?->currentLesson()->first();

        if ($program === null || $programLesson === null) {
            return null;
        }

        $programLesson->setRelation('program', $program);

        if (! LessonBoards::ready($programLesson, $program) && TextProviders::available() !== []) {
            try {
                LessonBoards::prepare($programLesson, $program, (int) config('program.board_prepare_timeout'));
            } catch (Throwable $e) {
                report($e);
            }
        }

        return LessonBoards::for($programLesson, $program);
    }

    /**
     * Après une séance : le tableau de la leçon suivante est préparé après la réponse.
     */
    private function prepareNextBoard(User $user): void
    {
        $program = $user->activeProgram()->first();
        $next = $program?->currentLesson()->first();
        $next?->setRelation('program', $program);

        LessonBoards::queue($next, $program);
    }

    /**
     * Pas d'accès : vers les formules, avec le message qui correspond à la situation.
     */
    private function toPayment(User $user): RedirectResponse
    {
        $payment = $user->pendingPayment()->first();

        if ($payment !== null) {
            // Accès provisoire terminé (ou jamais accordé) : la vérification est en cours.
            return to_route('payment.show', $payment);
        }

        return to_route('payment.plans')->with('status', $user->latestSubscription !== null
            ? 'Votre abonnement a expiré : renouvelez-le pour reprendre vos séances.'
            : self::NO_SUBSCRIPTION);
    }

    /**
     * La séance en cours, après avoir clôturé celles qui sont finies ou abandonnées.
     */
    private function openLesson(User $user): ?Lesson
    {
        $open = $user->lessons()
            ->where('status', LessonStatus::InProgress)
            ->latest('id')
            ->get()
            ->filter(fn (Lesson $lesson) => $lesson->closeIfOver());

        return $open->first();
    }

    /**
     * La dernière séance commencée aujourd'hui (celle que le navigateur suit).
     */
    private function latestLesson(User $user): Lesson
    {
        return $user->lessons()
            ->whereNotNull('started_at')
            ->where('started_at', '>=', now()->subDay())
            ->latest('id')
            ->firstOrFail();
    }

    private function refuse(string $message, int $status, bool $quota = false): JsonResponse
    {
        return response()->json(['message' => $message, 'quota' => $quota], $status);
    }
}
