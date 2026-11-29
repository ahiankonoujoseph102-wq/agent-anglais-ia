<?php

namespace App\Http\Controllers;

use App\Enums\Language;
use App\Enums\LessonStatus;
use App\Enums\PaymentStatus;
use App\Support\Trial;
use App\Support\WelcomeFlow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        // Bienvenue de Teacher Joe : à la première ouverture d'un accès (une seule fois).
        if ($welcome = WelcomeFlow::redirect($user)) {
            return $welcome;
        }

        // Langue étudiée (anglais par défaut) : évaluation, formule et programme de cette langue.
        $studyLanguage = $user->studyLanguage();
        $assessment = $studyLanguage === Language::English ? $user->assessment : $user->assessmentIn($studyLanguage)->first();

        // Une évaluation encore ouverte peut être reprise tant que son temps n'est pas écoulé.
        $canTakeAssessment = $assessment === null || $assessment->closeIfOver();
        // Jamais passée, réinitialisée par l'administrateur ou en cours : elle passe avant tout le reste.
        $needsAssessment = $canTakeAssessment;

        // Séance d'essai dont le temps est pris : terminée tout de suite, la carte propose alors les formules.
        Trial::expireIfUsed($user);
        $subscription = $user->activeSubscription;
        $trial = $subscription?->isTrial() ? $subscription : null;
        $latestSubscription = $user->latestSubscription;
        $latestPayment = $user->latestPayment;

        // Accès offert par l'administrateur : « Accès offert jusqu'au … », et un message discret le jour de la fin et la veille.
        $granted = $subscription?->isGranted() && $trial === null ? $subscription : null;
        $grantEnding = $granted !== null
            && $granted->ends_at->copy()->startOfDay()->lte(now()->addDays((int) config('platform.granted_access.reminder_days'))->startOfDay());

        // Rappel de renouvellement (abonnement payé) : fin proche et aucun abonnement suivant déjà payé.
        $renewalDue = $subscription !== null
            && $granted === null
            && $trial === null
            && $latestSubscription?->is($subscription)
            && $subscription->ends_at->lte(now()->addDays((int) config('payment.renewal_reminder_days')));

        $program = $user->activeProgram;

        // Étape du parcours : 1 évaluation, 2 formule (et paiement), 3 programme, 4 séances.
        $journeyStep = match (true) {
            $needsAssessment && $subscription === null => 1,
            $subscription === null => 2,
            $program === null && $user->attestations()->doesntExist() => 3,
            default => 4,
        };
        $current = $program?->currentLesson;
        $current?->setRelation('program', $program);

        return view('dashboard', [
            'user' => $user,
            'program' => $program,
            'currentLesson' => $current,
            'progress' => $program?->progressPercent(),
            'streak' => $user->streakDays(),
            'skills' => $user->skillAverages(),
            'openErrors' => $user->openErrors()->limit(5)->get(),
            'openErrorsCount' => $user->openErrors()->count(),
            // « Séances faites » : affiché seulement quand il y en a (vrai nombre de séances orales terminées).
            'lessonsDone' => $user->lessons()->where('status', LessonStatus::Completed)->count(),
            'attestations' => $user->attestations()->where('language', $studyLanguage->value)->orderBy('level')->get(),
            'lastLevelTest' => $user->levelTests()->latest('id')->first(),
            'assessment' => $assessment,
            'studyLanguage' => $studyLanguage,
            'canTakeAssessment' => $canTakeAssessment,
            'needsAssessment' => $needsAssessment,
            'subscription' => $subscription,
            'nextSubscription' => $subscription !== null && ! $latestSubscription?->is($subscription) ? $latestSubscription : null,
            'expiredSubscription' => $subscription === null ? $latestSubscription : null,
            'renewalDue' => $renewalDue,
            'granted' => $granted,
            // Séance d'essai gratuite : proposée (évaluation passée, jamais payé ni essayé), en cours, ou terminée.
            'trialOffer' => $subscription === null && Trial::eligible($user),
            'trial' => $trial,
            'trialLeft' => $trial !== null ? min(Trial::secondsLeft($trial, false), (int) $user->remainingSecondsToday(false)) : null,
            'grantEnding' => $grantEnding,
            'pendingPayment' => $latestPayment?->status === PaymentStatus::Pending ? $latestPayment : null,
            'rejectedPayment' => $latestPayment?->status === PaymentStatus::Rejected ? $latestPayment : null,
            // Temps du jour restant, partagé entre la séance orale et « Mes cours » (temps réellement restant).
            'remainingSeconds' => $user->remainingSecondsToday(false),
            // Séance orale déjà ouverte (autre onglet) : elle peut être reprise.
            'canStartToday' => $subscription !== null && ($user->canStartSessionToday() || $user->lessons()->where('status', LessonStatus::InProgress)->exists()),
            'lastLesson' => $user->lessons()->whereNotNull('summary')->latest('id')->first(),
            'journeyStep' => $journeyStep,
            // « Mes cours » : carte secondaire, seulement avec un accès actif.
            'showCourses' => $subscription !== null,
            'assessmentMinutes' => (int) config('platform.assessment.max_minutes'),
            // « Réécouter le message de bienvenue » : seulement pour un apprenant qui a eu un accès.
            'welcomeReplay' => $user->subscriptions()->exists(),
        ]);
    }
}
