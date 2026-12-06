<x-layout title="Mon espace" install>
    {{-- Vrai dès qu'un rappel de « Enregistrer ma séance » est affiché : l'aide « Comment partager ma vidéo » suit. --}}
    @php
        $recordShare = false;
        // Professeur de l'apprenant (Teacher Joe, ou Teacher Rose s'il l'a choisie).
        $myTeacher = \App\Support\Teachers\Teachers::forUser($user);
        // Langue apprise, écrite dans la langue du site (« anglais », « German »…).
        $language = \App\Support\Languages\Languages::learning($user);
    @endphp
    <div class="welcome rise">
        {{-- Petit visage du professeur de l'apprenant (au lieu du logo). --}}
        <span class="hero-teacher-face welcome-face"><img src="{{ \App\Support\Asset::url($myTeacher->portrait()) }}" width="56" height="56" alt=""></span>
        <div>
            {{-- Prénom seulement (jamais le nom de famille ni un mot de rôle comme « Administrateur »). --}}
            <h1>{{ __('Bonjour') }}{{ ($firstName = \App\Support\LearnerName::first($user)) !== null ? ' '.$firstName : '' }}</h1>
            <p>{{ $myTeacher->pronoun() === 'elle' ? __('Votre professeure :teacher est prête.', ['teacher' => $myTeacher->name()]) : __('Votre professeur :teacher est prêt.', ['teacher' => $myTeacher->name()]) }}</p>
        </div>
    </div>

    {{-- « Nouveau : Teacher Rose est arrivée ! » : abonné qui ne l'a jamais essayée ; compact, le bouton de la prochaine
         étape reste visible sans défiler à 360 × 640. --}}
    <x-teacher-news :user="$user" />

    {{-- Prochaine étape : TOUJOURS la première carte, une seule action principale (bouton orange) ; sur téléphone, le
         bouton passe juste sous le titre (CSS), l'explication dessous. --}}
    <section class="card next-card rise" aria-labelledby="next-step-title" style="--i: 1">
        <span class="next-card-eyebrow">{{ __('Prochaine étape') }}</span>
        @if ($needsAssessment && ! $subscription)
            <h2 id="next-step-title">{{ __('Passez votre évaluation gratuite') }}</h2>
            <p>{{ __("Parlez :minutes minutes avec :teachers pour connaître votre niveau d':language, puis découvrez une première leçon et posez vos questions. C'est gratuit : une évaluation par compte.", ['minutes' => $assessmentMinutes, 'teachers' => \App\Support\Teachers\Teachers::names(), 'language' => $language]) }}</p>
            <a href="{{ route('assessment.show') }}" class="btn btn-accent btn-lg btn-block btn-next"><x-icon name="mic" /> {{ __('Commencer mon évaluation gratuite') }}</a>
            @if (\App\Support\SessionRecording::enabled('assessment'))
                <x-recording-hint share="partager-ma-video" :teacher="\App\Support\Teachers\Teachers::default()" />
                @php $recordShare = true; @endphp
            @endif
        @elseif ($pendingPayment && ! $subscription)
            <h2 id="next-step-title">{{ __('Nous vérifions votre paiement') }}</h2>
            <p>{{ __(":plan, :amount, envoyé le :date. Votre formule sera activée ici dès la vérification : vous n'avez rien d'autre à faire.", ['plan' => __($pendingPayment->plan_name), 'amount' => $pendingPayment->formattedAmount(), 'date' => \App\Support\Duration::at($pendingPayment->created_at, false)]) }}</p>
            <a href="{{ route('payment.show', $pendingPayment) }}" class="btn btn-lg btn-block">{{ __('Suivre mon paiement') }} <x-icon name="arrow-right" /></a>
        @elseif (! $subscription)
            @if ($trialOffer)
                {{-- Séance d'essai gratuite : après l'évaluation, une fois par compte (App\Support\Trial). --}}
                <h2 id="next-step-title">{{ __(':minutes minutes de cours offertes', ['minutes' => \App\Support\Trial::minutes()]) }}</h2>
                <p>
                    @if ($user->level)
                        {{ __('Votre niveau : :level (:label).', ['level' => $user->level->value, 'label' => $user->level->label()]) }}
                    @endif
                    {{ __("Découvrez un vrai cours avec :teacher avant de choisir : votre programme, la leçon au tableau, la pratique à l'oral et l'aide à vos cours d':language. Gratuit, une fois par compte, à utiliser dans les :validity.", ['teacher' => $myTeacher->name(), 'language' => $language, 'validity' => \App\Support\Trial::validity()]) }}
                </p>
                <form method="POST" action="{{ route('trial.claim') }}">
                    @csrf
                    <button type="submit" class="btn btn-accent btn-lg btn-block btn-next"><x-icon name="gift" /> {{ __('Commencer mon essai gratuit') }}</button>
                </form>
                <a href="{{ route('payment.plans') }}">{{ __('Voir les formules') }}</a>
            @elseif ($expiredSubscription?->isTrial())
                <h2 id="next-step-title">{{ __('Votre essai gratuit est terminé') }}</h2>
                <p>{{ __("Merci d'avoir essayé un cours avec :teacher. Pour continuer chaque jour, choisissez une formule : votre niveau, votre programme et vos erreurs à revoir vous attendent, là où vous les avez laissés.", ['teacher' => $myTeacher->name()]) }}</p>
                <a href="{{ route('payment.plans') }}" class="btn btn-accent btn-lg btn-block">{{ __('Choisir ma formule') }} <x-icon name="arrow-right" /></a>
            @elseif ($expiredSubscription?->isGranted())
                <h2 id="next-step-title">{{ __('Votre accès offert est terminé') }}</h2>
                <p>{{ __('Votre accès offert à la formule :plan a pris fin le :date. Choisissez une formule pour continuer : votre niveau et votre programme vous attendent.', ['plan' => __($expiredSubscription->plan_name), 'date' => \App\Support\Dates::day($expiredSubscription->ends_at)]) }}</p>
                <a href="{{ route('payment.plans') }}" class="btn btn-accent btn-lg btn-block">{{ __('Choisir ma formule') }} <x-icon name="arrow-right" /></a>
            @elseif ($expiredSubscription)
                <h2 id="next-step-title">{{ __('Votre abonnement a expiré') }}</h2>
                <p>{{ __('Votre formule :plan a pris fin le :date. Vos séances sont en pause ; renouvelez votre formule : votre niveau et votre programme vous attendent.', ['plan' => __($expiredSubscription->plan_name), 'date' => \App\Support\Dates::day($expiredSubscription->ends_at)]) }}</p>
                <a href="{{ route('payment.plans') }}" class="btn btn-accent btn-lg btn-block">{{ __('Renouveler') }} <x-icon name="arrow-right" /></a>
            @else
                <h2 id="next-step-title">{{ __('Choisissez votre formule') }}</h2>
                <p>
                    @if ($user->level)
                        {{ __('Votre niveau : :level (:label).', ['level' => $user->level->value, 'label' => $user->level->label()]) }}
                    @endif
                    {{ __('Choisissez une formule et payez par Mobile Money : vos séances orales quotidiennes commencent tout de suite après.') }}
                </p>
                <a href="{{ route('payment.plans') }}" class="btn btn-accent btn-lg btn-block">{{ __('Choisir ma formule') }} <x-icon name="arrow-right" /></a>
            @endif
        @elseif (! $program && ! $attestations->contains('level', \App\Enums\Level::C2))
            <h2 id="next-step-title">{{ __('Construisons votre programme') }}</h2>
            <p>{{ __('Répondez à 4 petites questions : :teacher prépare un programme adapté à votre objectif et à votre rythme.', ['teacher' => $myTeacher->name()]) }}</p>
            <a href="{{ route('program.questionnaire', 1) }}" class="btn btn-lg btn-block">{{ __('Construire mon programme') }} <x-icon name="arrow-right" /></a>
        @elseif ($program?->status === \App\Enums\ProgramStatus::LevelTestDue)
            <h2 id="next-step-title">{{ __('Bilan de fin de niveau :level', ['level' => $program->level->value]) }}</h2>
            <p>{{ __('Vous avez terminé les 12 unités ! Passez le bilan oral avec :teacher pour obtenir votre attestation et passer au niveau suivant.', ['teacher' => $myTeacher->name()]) }}</p>
            <a href="{{ route('level-test.show') }}" class="btn btn-lg btn-block"><x-icon name="award" /> {{ __('Passer mon bilan') }}</a>
        @else
            <h2 id="next-step-title">{{ __('Votre séance du jour') }}</h2>
            @if ($currentLesson)
                <p>
                    {{ __('Unité') }} {{ $currentLesson->unit_number }} · {{ $currentLesson->unit()->title }} —
                    {{ __('leçon') }} {{ $currentLesson->lesson_number }} : {{ $currentLesson->focusLabel() }}
                </p>
            @endif
            @if ($canStartToday)
                <p>{{ \App\Support\DailyTime::remainingSentence((int) $remainingSeconds) }} {{ __('Ce temps est partagé entre la séance orale et « Mes cours ».') }}</p>
                <a href="{{ route('lesson.show') }}" class="btn btn-lg btn-block"><x-icon name="mic" /> {{ __('Parler avec :teacher', ['teacher' => \App\Support\Teachers\Teachers::forUser(auth()->user())->name()]) }}</a>
                {{-- Choix du professeur visible avant de commencer (« Changer » mène à la carte « Votre professeur »). --}}
                <x-teacher-switch :teacher="$myTeacher" back="" />
                @if (\App\Support\SessionRecording::enabled('lesson'))
                    <x-recording-hint share="partager-ma-video" />
                    @php $recordShare = true; @endphp
                @endif
            @else
                {{-- Temps du jour épuisé : rien à lancer, la suite est de relire sa dernière séance. --}}
                @if ($lastLesson?->program_lesson_id && $lastLesson->started_at && \App\Support\Practice\PracticeAudio::enabled())
                    {{-- La révision à voix haute ne prend rien sur le temps du jour : c'est la suite toute trouvée. --}}
                    <p>{{ __(\App\Support\DailyTime::EXHAUSTED) }} {{ __('En attendant, révisez à voix haute les phrases de votre dernière séance : cela ne prend rien sur votre temps.') }}</p>
                    <a href="{{ route('practice.show', $lastLesson) }}" class="btn btn-lg btn-block btn-next"><x-icon name="headphones" /> {{ __('Réviser à voix haute') }}</a>
                @else
                    <p>{{ __(\App\Support\DailyTime::EXHAUSTED) }} {{ __('En attendant, relisez votre dernière séance et votre devoir.') }}</p>
                    <a href="{{ route('lessons.history') }}" class="btn btn-lg btn-block btn-next"><x-icon name="book" /> {{ __('Revoir ma dernière séance') }}</a>
                @endif
            @endif
            @if ($lastLesson?->summary)
                <h3 class="next-step">{{ __('Dernière séance') }}</h3>
                <p>{{ $lastLesson->summary }}</p>
                @if ($lastLesson->homework)
                    <p><strong>{{ __('Devoir :') }}</strong> {{ $lastLesson->homework }}</p>
                    <p class="muted small">{{ __('À dire à :teacher au début de votre prochaine séance.', ['teacher' => $lastLesson->teacher()->name()]) }}</p>
                @endif
                @if ($lastLesson->program_lesson_id)
                    <p><a href="{{ route('lessons.history', ['reviser' => $lastLesson->id]) }}#seance-{{ $lastLesson->id }}"><x-icon name="list" /> {{ __('Réviser le tableau de ma dernière séance') }}</a></p>
                    @if ($lastLesson->started_at && \App\Support\Practice\PracticeAudio::enabled())
                        <p><a href="{{ route('practice.show', $lastLesson) }}"><x-icon name="headphones" /> {{ __('Réviser à voix haute (écouter, répéter, vous enregistrer)') }}</a></p>
                    @endif
                @endif
            @endif
        @endif

        {{-- Séance d'essai en cours : temps restant, jusqu'à quand, et ce qu'elle permet de découvrir. --}}
        @if ($trial)
            <p class="next-card-note">
                <x-icon name="gift" />
                <span>
                    <strong>{{ $trialLeft > 0 ? __('Essai gratuit : encore :duration', ['duration' => \App\Support\Duration::format($trialLeft)]) : __('Essai gratuit : temps utilisé') }}</strong>,
                    {{ __("jusqu'au :date. À découvrir : la séance du jour au tableau, et « Mes cours » (menu) pour une leçon d':language de l'école. Ce temps est partagé entre les deux.", ['date' => \App\Support\Duration::at($trial->ends_at, false), 'language' => $language]) }}
                    <a href="{{ route('payment.plans') }}">{{ __('Voir les formules') }}</a>
                </span>
            </p>
        @endif

        {{-- Accès offert : jusqu'à quand, avec quelle formule. --}}
        @if ($granted)
            <p class="next-card-note">
                <x-icon name="gift" />
                @if ($granted->isAmbassadorMonth())
                    <span><strong>{{ __("Mois gratuit d'ambassadeur jusqu'au :date", ['date' => \App\Support\Dates::day($granted->ends_at)]) }}</strong> {{ __('avec la formule :plan.', ['plan' => __($granted->plan_name)]) }} <a href="{{ route('ambassador.show') }}">{{ __('Espace ambassadeur') }}</a></span>
                @else
                    <span><strong>{{ __("Accès offert jusqu'au :date", ['date' => \App\Support\Dates::day($granted->ends_at)]) }}</strong> {{ __('avec la formule :plan.', ['plan' => __($granted->plan_name)]) }}</span>
                @endif
            </p>
        @endif

        {{-- Accès provisoire : séances ouvertes pendant la vérification du paiement, avec le temps restant. --}}
        @if ($subscription?->isProvisional() && $pendingPayment)
            <p class="next-card-note">
                <x-icon name="clock" />
                <span>
                    <strong>{{ __('Accès provisoire : encore :duration', ['duration' => \App\Support\Duration::format(max(1, (int) ceil(now()->diffInSeconds($subscription->provisional_until) / 60)) * 60)]) }}</strong>
                    {{ __("(jusqu'au :date), pendant que notre équipe vérifie votre paiement.", ['date' => \App\Support\Duration::at($subscription->provisional_until, false)]) }}
                    <a href="{{ route('payment.show', $pendingPayment) }}">{{ __('Voir mon paiement') }}</a>
                </span>
            </p>
        @endif
    </section>

    {{-- Où en est l'apprenant dans le parcours : sous la prochaine étape, pour que son bouton reste dans le premier écran. --}}
    <x-stepper :labels="[__('Évaluation'), __('Formule'), __('Programme'), __('Séances')]" :current="$journeyStep" :label="__('Votre parcours')" />

    {{-- Avis : élève qui peut en laisser un et ne l'a pas encore fait (minutes offertes pour tout avis). Juste sous la
         prochaine étape (demande du fondateur, 2 novembre 2026 : il fallait défiler pour le trouver). --}}
    <x-review-invite class="rise" />

    {{-- Avis sur Google : élève qui a déjà donné son avis sur le site (il peut le copier), caché par « C'est fait ». --}}
    <x-google-review class="rise" />

    {{-- Club des abonnés : abonné payant actif seulement, juste sous la prochaine étape (le plus visible sans lui
         prendre sa place). --}}
    <x-club-invite class="rise" />

    {{-- Abonné payant avec un programme : heure de ses séances, rappels sur ce téléphone, e-mail à ajouter. --}}
    <x-lesson-reminders class="rise" />


    {{-- Niveau validé il y a moins de 14 jours : on le fête juste après la prochaine étape, attestation à portée de main. --}}
    @php
        $freshAttestation = $attestations->sortByDesc('issued_at')->first(fn ($a) => $a->issued_at->gt(now()->subDays(14)));
    @endphp
    @if ($freshAttestation)
        <section class="card attestation-fresh rise" aria-labelledby="attestation-fresh-title">
            <div class="card-title"><span class="icon-bubble icon-bubble-accent"><x-icon name="award" /></span><h2 id="attestation-fresh-title">{{ __('Bravo, niveau :level validé !', ['level' => $freshAttestation->level->value]) }}</h2></div>
            <p>{{ __("Votre attestation de niveau :level (:label) est prête. Chacun peut vérifier qu'elle est authentique grâce à son code.", ['level' => $freshAttestation->level->value, 'label' => $freshAttestation->level->label()]) }}</p>
            <a class="btn btn-outline btn-block" href="{{ route('attestation.download', $freshAttestation) }}"><x-icon name="download" /> {{ __('Télécharger mon attestation') }}</a>
            <a class="btn btn-outline btn-block" href="{{ \App\Support\ShareLinks::attestationUrl($freshAttestation) }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> {{ __('Partager mon attestation') }}</a>
        </section>
    @endif

    {{-- Abonné sans évaluation (réinitialisée par l'administrateur) : invitation juste après la prochaine étape. --}}
    @if ($needsAssessment && $subscription)
        <section class="card next-step rise" aria-labelledby="assessment-invite">
            <div class="card-title"><span class="icon-bubble icon-bubble-primary"><x-icon name="mic" /></span><h2 id="assessment-invite">{{ __('Passez votre évaluation gratuite') }}</h2></div>
            <p>{{ __(':minutes minutes avec :teachers pour mesurer votre niveau, puis une mini-leçon et vos questions.', ['minutes' => $assessmentMinutes, 'teachers' => \App\Support\Teachers\Teachers::names()]) }}</p>
            {{-- Contour : le seul bouton orange reste celui de la prochaine étape ; un libellé différent pour une action différente. --}}
            <a href="{{ route('assessment.show') }}" class="btn btn-outline btn-block"><x-icon name="mic" /> {{ __('Passer mon évaluation gratuite') }}</a>
            {{-- Le rappel « Enregistrer ma séance » n'est dit qu'une fois sur la page. --}}
            @if (\App\Support\SessionRecording::enabled('assessment') && ! $recordShare)
                <x-recording-hint share="partager-ma-video" :teacher="\App\Support\Teachers\Teachers::default()" />
                @php $recordShare = true; @endphp
            @endif
        </section>
    @endif

    {{-- « Comment partager ma vidéo » : seulement quand une séance qui s'enregistre est proposée plus haut. --}}
    @if ($recordShare)
        <x-recording-share class="rise" />
    @endif

    @if ($rejectedPayment && ! $pendingPayment)
        <div class="alert alert-error rise" role="alert">
            <x-icon name="alert" />
            <div>
                <strong>{{ __("Nous n'avons pas pu valider votre paiement du :date.", ['date' => \App\Support\Dates::day($rejectedPayment->created_at, false)]) }}</strong><br>
                @if ($rejectedPayment->rejection_reason)
                    {{ __('Motif :') }} {{ $rejectedPayment->rejection_reason }}<br>
                @endif
                <a href="{{ route('payment.show', $rejectedPayment) }}">{{ __('Voir mon paiement et nous écrire') }}</a>
            </div>
        </div>
    @endif

    @if ($grantEnding && ! $pendingPayment)
        <div class="alert alert-warning rise" role="status">
            <x-icon name="calendar" />
            <div>
                @if ($granted->isAmbassadorMonth())
                    <strong>{{ $granted->ends_at->isToday() ? __("Votre mois gratuit d'ambassadeur se termine aujourd'hui, le :date.", ['date' => \App\Support\Duration::at($granted->ends_at, false)]) : __("Votre mois gratuit d'ambassadeur se termine demain, le :date.", ['date' => \App\Support\Duration::at($granted->ends_at, false)]) }}</strong>
                    {{ __('Il est renouvelé chaque mois si vous respectez les conditions du programme.') }}
                @else
                    <strong>{{ $granted->ends_at->isToday() ? __("Votre accès offert se termine aujourd'hui, le :date.", ['date' => \App\Support\Duration::at($granted->ends_at, false)]) : __('Votre accès offert se termine demain, le :date.', ['date' => \App\Support\Duration::at($granted->ends_at, false)]) }}</strong>
                    {{ __('Choisissez une formule pour continuer vos séances sans interruption.') }}
                    <a class="btn btn-accent btn-block next-step" href="{{ route('payment.plans') }}">{{ __('Choisir ma formule') }}</a>
                @endif
            </div>
        </div>
    @endif

    @if ($renewalDue && ! $pendingPayment)
        <div class="alert alert-warning rise" role="status">
            <x-icon name="calendar" />
            <div>
                <strong>{{ __('Votre formule se termine le :date.', ['date' => \App\Support\Duration::at($subscription->ends_at)]) }}</strong>
                {{ __('Renouvelez-la pour continuer vos séances sans interruption : la nouvelle période commencera à cette date.') }}
                <a class="btn btn-outline btn-block next-step" href="{{ route('payment.plans') }}">{{ __('Renouveler') }}</a>
            </div>
        </div>
    @endif

    @if ($nextSubscription)
        <p class="muted">
            {{ __('Prochaine formule déjà payée : :plan, du :start au :end.', ['plan' => __($nextSubscription->plan_name), 'start' => \App\Support\Dates::day($nextSubscription->starts_at), 'end' => \App\Support\Dates::day($nextSubscription->ends_at)]) }}
        </p>
    @endif

    {{-- Choix du professeur : seulement quand au moins deux professeurs sont prêts (voix et visage). --}}
    <x-teacher-choice class="rise" />

    {{-- « Mes cours » : complément facultatif, après la prochaine étape et la séance orale du jour. --}}
    @if ($showCourses)
        <section class="card rise" aria-labelledby="courses-card-title" style="--i: 2">
            <div class="card-title">
                <span class="icon-bubble"><x-icon name="book" /></span>
                <h2 id="courses-card-title">{{ __('Mes cours') }}</h2>
            </div>
            <p>
                {{ __("Un complément facultatif pour vos leçons d':language de l'école, de l'université ou de votre formation.", ['language' => $language]) }}
                {{ \App\Support\CourseFiles::offer() }} : {{ __(':teacher vous aide à les comprendre et à vous exercer.', ['teacher' => \App\Support\Teachers\Teachers::forUser(auth()->user())->name()]) }}
            </p>
            <p class="course-counter"><x-icon name="clock" /> <span>{{ __('Pris sur votre temps du jour, partagé avec la séance orale.') }}</span></p>
            <a href="{{ route('courses.index') }}" class="btn btn-outline btn-block"><x-icon name="arrow-right" /> {{ __('Ouvrir Mes cours') }}</a>
        </section>
    @endif

    <div class="stats stats-main">
        <div class="stat rise" style="--i: 2">
            <div class="label"><x-icon name="level" /> {{ __('Mon niveau') }}</div>
            {{-- Évaluation à (re)passer : aucun ancien niveau affiché comme niveau actuel. --}}
            @if ($user->level && ! $needsAssessment)
                <div class="value">{{ $user->level->value }}</div>
                <div class="detail">{{ $user->level->label() }} · <a href="{{ route('assessment.show') }}">{{ __('Mon résultat') }}</a></div>
            @elseif (! $needsAssessment)
                <div class="value">—</div>
                <div class="detail"><a href="{{ route('assessment.show') }}">{{ __('Choisir mon niveau') }}</a></div>
            @else
                <div class="value">—</div>
                <div class="detail">{{ __('Pas encore évalué') }}</div>
            @endif
        </div>

        <div class="stat rise" style="--i: 3">
            <div class="label"><x-icon name="money" /> {{ __('Ma formule') }}</div>
            @if ($subscription)
                <div class="value">{{ __($subscription->plan_name) }}</div>
                <div class="detail">
                    {{ __(":minutes minutes par jour, jusqu'au :date", ['minutes' => $subscription->daily_minutes, 'date' => \App\Support\Dates::day($subscription->ends_at)]) }}
                    {{-- Renouveler ou changer de formule à tout moment (la fiche du site de Teacher Joe et de Teacher Rose le dit) ;
                         accès offert ou mois d'ambassadeur : choisir une formule payée. --}}
                    · <a href="{{ route('payment.plans') }}">{{ $subscription->isGranted() ? __('Choisir une formule') : __('Renouveler ou changer') }}</a>
                </div>
            @else
                <div class="value">{{ __('Aucune') }}</div>
                <div class="detail">{{ __("Pas d'abonnement actif") }}</div>
            @endif
        </div>

        <div class="stat rise" style="--i: 4">
            <div class="label"><x-icon name="clock" /> {{ __("Temps restant aujourd'hui") }}</div>
            @if ($remainingSeconds !== null)
                <div class="value">{{ \App\Support\Duration::format($remainingSeconds) }}</div>
                <div class="detail">{{ __('sur :minutes minutes, séance orale et « Mes cours »', ['minutes' => $subscription->daily_minutes]) }}</div>
            @else
                <div class="value">—</div>
                <div class="detail">{{ __('Disponible avec un abonnement') }}</div>
            @endif
        </div>

        <div class="stat rise" style="--i: 5">
            <div class="label"><x-icon name="chart" /> {{ __('Ma progression') }}</div>
            @if ($program)
                <div class="value">{{ $progress }} %</div>
                <div class="progress" role="progressbar" aria-label="{{ __('Progression du niveau :level', ['level' => $program->level->value]) }}" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"><span style="width: {{ $progress }}%"></span></div>
                <div class="detail">{{ __('du niveau :level', ['level' => $program->level->value]) }} · <a href="{{ route('program.show') }}">{{ __('Mon programme') }}</a></div>
            @else
                <div class="value">—</div>
                <div class="detail">{{ __('Avec votre programme personnel') }}</div>
            @endif
        </div>
    </div>

    {{-- Changer d'objectif, de profil ou de rythme sans perdre sa progression (ProgramAnswersController). --}}
    @if ($program)
        <p class="edit-goals reveal">
            <a class="btn btn-outline btn-block" href="{{ route('program.answers.edit', [$program, 1]) }}"><x-icon name="target" /> {{ __('Modifier mes objectifs') }}</a>
        </p>
    @endif

    @if ($assessment?->feedback)
        <section class="card next-step reveal">
            <div class="card-title"><span class="icon-bubble icon-bubble-accent"><x-icon name="badge-check" /></span><h2>{{ __("L'avis de :teacher", ['teacher' => $assessment->teacher()->name()]) }}</h2></div>
            <p>{{ $assessment->feedback }}</p>
        </section>
    @endif

    @if ($lastLevelTest?->passed === false && $program?->status === \App\Enums\ProgramStatus::Active)
        <section class="card next-step reveal">
            <h2>{{ __('Résultat de votre bilan de niveau :level', ['level' => $lastLevelTest->level->value]) }}</h2>
            <p>{{ $lastLevelTest->feedback }}</p>
            <p><strong>{{ __('Unités à reprendre :') }}</strong> {{ implode(', ', $lastLevelTest->units_to_review ?? []) }}. {{ __('Elles ont été replacées dans votre calendrier.') }}</p>
        </section>
    @endif

    @if ($program || $streak > 0)
        <section class="next-step">
            <h2 class="next-step">{{ __('Mon suivi') }}</h2>
            {{-- Deux colonnes égales ; « Séances faites » en troisième seulement quand il y en a. --}}
            <div class="stats {{ $lessonsDone > 0 ? '' : 'stats-pair' }}">
                @if ($lessonsDone > 0)
                    <div class="stat reveal">
                        <div class="label"><x-icon name="check-circle" /> {{ __('Séances faites') }}</div>
                        <div class="value">{{ $lessonsDone }}</div>
                        <div class="detail">{{ $lessonsDone > 1 ? __('séances orales terminées') : __('séance orale terminée') }}</div>
                    </div>
                @endif
                <div class="stat reveal">
                    <div class="label"><x-icon name="fire" /> {{ __('Série en cours') }}</div>
                    <div class="value">{{ $streak }} {{ $streak === 1 ? __('jour') : __('jours') }}</div>
                    <div class="detail">{{ __('de séances consécutives') }}</div>
                </div>
                <div class="stat reveal" style="--i: 1">
                    <div class="label"><x-icon name="edit" /> {{ __('Erreurs à revoir') }}</div>
                    <div class="value">{{ $openErrorsCount }}</div>
                    <div class="detail"><a href="{{ route('lessons.history') }}">{{ __('Mes séances et mes erreurs') }}</a></div>
                </div>
            </div>

            @if (collect($skills)->filter()->isNotEmpty())
                <div class="card next-step reveal">
                    <h3>{{ __('Mes compétences') }} <span class="muted small">{{ __('(moyenne des 10 dernières séances, sur 5)') }}</span></h3>
                    <ul class="skills-chart">
                        @foreach (\App\Enums\Skill::cases() as $skill)
                            @php
                                $score = $skills[$skill->value];
                            @endphp
                            <li title="{{ $skill->label() }} : {{ $score !== null ? number_format($score, 1, ',', '') : '—' }} {{ __('sur 5') }}">
                                <span class="skill-name">{{ $skill->label() }}</span>
                                <span class="skill-track"><span class="skill-bar" style="width: {{ $score ? $score * 20 : 0 }}%"></span></span>
                                <span class="skill-value">{{ $score !== null ? number_format($score, 1, ',', '') : '—' }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($openErrors->isNotEmpty())
                <div class="card reveal">
                    <h3>{{ __('Erreurs en cours') }}</h3>
                    @foreach ($openErrors as $error)
                        <p class="error-item"><span class="wrong" lang="{{ $program?->languageCode() ?? 'en' }}">{{ $error->wrong }}</span> → <strong lang="{{ $program?->languageCode() ?? 'en' }}">{{ $error->correct }}</strong></p>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    @if ($attestations->isNotEmpty())
        <section class="card next-step reveal">
            <div class="card-title"><span class="icon-bubble icon-bubble-accent"><x-icon name="award" /></span><h2>{{ __('Mes attestations de niveau') }}</h2></div>
            @foreach ($attestations as $attestation)
                <p>
                    {{ __('Niveau :level (:label), le :date', ['level' => $attestation->level->value, 'label' => $attestation->level->label(), 'date' => \App\Support\Dates::day($attestation->issued_at)]) }}
                    — <a href="{{ route('attestation.download', $attestation) }}"><x-icon name="download" /> {{ __("Télécharger l'attestation") }}</a>
                    — <a href="{{ \App\Support\ShareLinks::attestationUrl($attestation) }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> {{ __('Partager mon attestation') }}</a>
                </p>
            @endforeach
        </section>
    @endif

    <x-invite-friend class="card next-step reveal" />

    <p class="center next-step"><a href="{{ route('account.edit') }}"><x-icon name="user" /> {{ __('Mon compte et mon adresse e-mail') }}</a></p>
    @if ($user->review()->exists())
        <p class="center"><a href="{{ route('reviews.edit') }}"><x-icon name="star" /> {{ __('Modifier mon avis') }}</a></p>
    @endif
    @if ($welcomeReplay)
        <p class="center welcome-replay"><a href="{{ route('welcome.show', ['reecouter' => 1]) }}"><x-icon name="play" /> {{ __('Réécouter le message de bienvenue') }}</a></p>
    @endif
</x-layout>
