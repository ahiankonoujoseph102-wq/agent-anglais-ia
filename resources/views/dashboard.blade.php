<x-layout title="Mon espace" install>
    {{-- Vrai dès qu'un rappel de « Enregistrer ma séance » est affiché : l'aide « Comment partager ma vidéo » suit. --}}
    @php
        $recordShare = false;
        // Professeur de l'apprenant (Teacher Joe, ou Teacher Rose s'il l'a choisie).
        $myTeacher = \App\Support\Teachers\Teachers::forUser($user);
    @endphp
    <div class="welcome rise">
        {{-- Petit visage du professeur de l'apprenant (au lieu du logo). --}}
        <span class="hero-teacher-face welcome-face"><img src="{{ \App\Support\Asset::url($myTeacher->portrait()) }}" width="56" height="56" alt=""></span>
        <div>
            {{-- Prénom seulement (jamais le nom de famille ni un mot de rôle comme « Administrateur »). --}}
            <h1>Bonjour{{ ($firstName = \App\Support\LearnerName::first($user)) !== null ? ' '.$firstName : '' }}</h1>
            <p>{{ $myTeacher->pronoun() === 'elle' ? 'Votre professeure' : 'Votre professeur' }} {{ $myTeacher->name() }} est {{ $myTeacher->pronoun() === 'elle' ? 'prête' : 'prêt' }}.</p>
        </div>
    </div>

    {{-- « Nouveau : Teacher Rose est arrivée ! » : abonné qui ne l'a jamais essayée ; compact, le bouton de la prochaine
         étape reste visible sans défiler à 360 × 640. --}}
    <x-teacher-news :user="$user" />

    {{-- Autre langue que l'anglais étudiée : rappel d'une ligne et retour à l'anglais. --}}
    <x-study-language :user="$user" />

    {{-- Prochaine étape : TOUJOURS la première carte, une seule action principale (bouton orange) ; sur téléphone, le
         bouton passe juste sous le titre (CSS), l'explication dessous. --}}
    <section class="card next-card rise" aria-labelledby="next-step-title" style="--i: 1">
        <span class="next-card-eyebrow">Prochaine étape</span>
        @if ($needsAssessment && ! $subscription)
            <h2 id="next-step-title">Passez votre évaluation gratuite</h2>
            <p>
                Parlez {{ $assessmentMinutes }} minutes avec {{ \App\Support\Teachers\Teachers::names() }} pour connaître votre niveau
                d'{{ $studyLanguage->label() }}, puis découvrez une première leçon et posez vos questions. C'est gratuit : une évaluation par compte{{ $studyLanguage === \App\Enums\Language::English ? '' : ' et par langue' }}.
            </p>
            <a href="{{ route('assessment.show', $studyLanguage === \App\Enums\Language::English ? [] : ['langue' => $studyLanguage->slug()]) }}" class="btn btn-accent btn-lg btn-block btn-next"><x-icon name="mic" /> Commencer mon évaluation gratuite</a>
            @if (\App\Support\SessionRecording::enabled('assessment'))
                <x-recording-hint share="partager-ma-video" :teacher="\App\Support\Teachers\Teachers::default()" />
                @php $recordShare = true; @endphp
            @endif
        @elseif ($pendingPayment && ! $subscription)
            <h2 id="next-step-title">Nous vérifions votre paiement</h2>
            <p>
                {{ $pendingPayment->plan_name }}, {{ $pendingPayment->formattedAmount() }}, envoyé le
                {{ \App\Support\Duration::at($pendingPayment->created_at, false) }}. Votre formule sera activée ici dès la vérification :
                vous n'avez rien d'autre à faire.
            </p>
            <a href="{{ route('payment.show', $pendingPayment) }}" class="btn btn-lg btn-block">Suivre mon paiement <x-icon name="arrow-right" /></a>
        @elseif (! $subscription)
            @if ($trialOffer)
                {{-- Séance d'essai gratuite : après l'évaluation, une fois par compte (App\Support\Trial). --}}
                <h2 id="next-step-title">{{ \App\Support\Trial::minutes() }} minutes de cours offertes</h2>
                <p>
                    @if ($user->level)
                        Votre niveau : {{ $user->level->value }} ({{ $user->level->label() }}).
                    @endif
                    Découvrez un vrai cours avec {{ $myTeacher->name() }} avant de choisir : votre programme, la leçon au tableau,
                    la pratique à l'oral et l'aide à vos cours d'anglais. Gratuit, une fois par compte, à utiliser dans les {{ \App\Support\Trial::validity() }}.
                </p>
                <form method="POST" action="{{ route('trial.claim') }}">
                    @csrf
                    <button type="submit" class="btn btn-accent btn-lg btn-block btn-next"><x-icon name="gift" /> Commencer mon essai gratuit</button>
                </form>
                <a href="{{ route('payment.plans') }}">Voir les formules</a>
            @elseif ($expiredSubscription?->isTrial())
                <h2 id="next-step-title">Votre essai gratuit est terminé</h2>
                <p>
                    Merci d'avoir essayé un cours avec {{ $myTeacher->name() }}. Pour continuer chaque jour, choisissez une formule :
                    votre niveau, votre programme et vos erreurs à revoir vous attendent, là où vous les avez laissés.
                </p>
                <a href="{{ route('payment.plans') }}" class="btn btn-accent btn-lg btn-block">Choisir ma formule <x-icon name="arrow-right" /></a>
            @elseif ($expiredSubscription?->isGranted())
                <h2 id="next-step-title">Votre accès offert est terminé</h2>
                <p>
                    Votre accès offert à la formule {{ $expiredSubscription->plan_name }} a pris fin le
                    {{ $expiredSubscription->ends_at->translatedFormat('j F Y') }}. Choisissez une formule pour continuer :
                    votre niveau et votre programme vous attendent.
                </p>
                <a href="{{ route('payment.plans') }}" class="btn btn-accent btn-lg btn-block">Choisir ma formule <x-icon name="arrow-right" /></a>
            @elseif ($expiredSubscription)
                <h2 id="next-step-title">Votre abonnement a expiré</h2>
                <p>
                    Votre formule {{ $expiredSubscription->plan_name }} a pris fin le
                    {{ $expiredSubscription->ends_at->translatedFormat('j F Y') }}. Vos séances sont en pause ;
                    renouvelez votre formule : votre niveau et votre programme vous attendent.
                </p>
                <a href="{{ route('payment.plans') }}" class="btn btn-accent btn-lg btn-block">Renouveler <x-icon name="arrow-right" /></a>
            @else
                <h2 id="next-step-title">Choisissez votre formule</h2>
                <p>
                    @if ($user->level)
                        Votre niveau : {{ $user->level->value }} ({{ $user->level->label() }}).
                    @endif
                    Choisissez une formule et payez par Mobile Money : vos séances orales quotidiennes commencent tout de suite après.
                </p>
                <a href="{{ route('payment.plans') }}" class="btn btn-accent btn-lg btn-block">Choisir ma formule <x-icon name="arrow-right" /></a>
            @endif
        @elseif (! $program && ! $attestations->contains('level', \App\Enums\Level::C2))
            <h2 id="next-step-title">Construisons votre programme</h2>
            <p>Répondez à 4 petites questions : {{ $myTeacher->name() }} prépare un programme adapté à votre objectif et à votre rythme.</p>
            <a href="{{ route('program.questionnaire', 1) }}" class="btn btn-lg btn-block">Construire mon programme <x-icon name="arrow-right" /></a>
        @elseif ($program?->status === \App\Enums\ProgramStatus::LevelTestDue)
            <h2 id="next-step-title">Bilan de fin de niveau {{ $program->level->value }}</h2>
            <p>Vous avez terminé les 12 unités ! Passez le bilan oral avec {{ $myTeacher->name() }} pour obtenir votre attestation et passer au niveau suivant.</p>
            <a href="{{ route('level-test.show') }}" class="btn btn-lg btn-block"><x-icon name="award" /> Passer mon bilan</a>
        @else
            <h2 id="next-step-title">Votre séance du jour</h2>
            @if ($currentLesson)
                <p>
                    Unité {{ $currentLesson->unit_number }} · {{ $currentLesson->unit()->title }} —
                    leçon {{ $currentLesson->lesson_number }} : {{ $currentLesson->focusLabel() }}
                </p>
            @endif
            @if ($canStartToday)
                <p>{{ \App\Support\DailyTime::remainingSentence((int) $remainingSeconds) }} Ce temps est partagé entre la séance orale et « Mes cours ».</p>
                <a href="{{ route('lesson.show') }}" class="btn btn-lg btn-block"><x-icon name="mic" /> Parler avec {{ \App\Support\Teachers\Teachers::forUser(auth()->user())->name() }}</a>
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
                    <p>{{ \App\Support\DailyTime::EXHAUSTED }} En attendant, révisez à voix haute les phrases de votre dernière séance : cela ne prend rien sur votre temps.</p>
                    <a href="{{ route('practice.show', $lastLesson) }}" class="btn btn-lg btn-block btn-next"><x-icon name="headphones" /> Réviser à voix haute</a>
                @else
                    <p>{{ \App\Support\DailyTime::EXHAUSTED }} En attendant, relisez votre dernière séance et votre devoir.</p>
                    <a href="{{ route('lessons.history') }}" class="btn btn-lg btn-block btn-next"><x-icon name="book" /> Revoir ma dernière séance</a>
                @endif
            @endif
            @if ($lastLesson?->summary)
                <h3 class="next-step">Dernière séance</h3>
                <p>{{ $lastLesson->summary }}</p>
                @if ($lastLesson->homework)
                    <p><strong>Devoir :</strong> {{ $lastLesson->homework }}</p>
                    <p class="muted small">À dire à {{ $lastLesson->teacher()->name() }} au début de votre prochaine séance.</p>
                @endif
                @if ($lastLesson->program_lesson_id)
                    <p><a href="{{ route('lessons.history', ['reviser' => $lastLesson->id]) }}#seance-{{ $lastLesson->id }}"><x-icon name="list" /> Réviser le tableau de ma dernière séance</a></p>
                    @if ($lastLesson->started_at && \App\Support\Practice\PracticeAudio::enabled())
                        <p><a href="{{ route('practice.show', $lastLesson) }}"><x-icon name="headphones" /> Réviser à voix haute (écouter, répéter, vous enregistrer)</a></p>
                    @endif
                @endif
            @endif
        @endif

        {{-- Séance d'essai en cours : temps restant, jusqu'à quand, et ce qu'elle permet de découvrir. --}}
        @if ($trial)
            <p class="next-card-note">
                <x-icon name="gift" />
                <span>
                    <strong>Essai gratuit : {{ $trialLeft > 0 ? 'encore '.\App\Support\Duration::format($trialLeft) : 'temps utilisé' }}</strong>,
                    jusqu'au {{ \App\Support\Duration::at($trial->ends_at, false) }}. À découvrir : la séance du jour au tableau, et
                    « Mes cours » (menu) pour une leçon d'anglais de l'école. Ce temps est partagé entre les deux.
                    <a href="{{ route('payment.plans') }}">Voir les formules</a>
                </span>
            </p>
        @endif

        {{-- Accès offert : jusqu'à quand, avec quelle formule. --}}
        @if ($granted)
            <p class="next-card-note">
                <x-icon name="gift" />
                @if ($granted->isAmbassadorMonth())
                    <span><strong>Mois gratuit d'ambassadeur jusqu'au {{ $granted->ends_at->translatedFormat('j F Y') }}</strong> avec la formule {{ $granted->plan_name }}. <a href="{{ route('ambassador.show') }}">Espace ambassadeur</a></span>
                @else
                    <span><strong>Accès offert jusqu'au {{ $granted->ends_at->translatedFormat('j F Y') }}</strong> avec la formule {{ $granted->plan_name }}.</span>
                @endif
            </p>
        @endif

        {{-- Accès provisoire : séances ouvertes pendant la vérification du paiement, avec le temps restant. --}}
        @if ($subscription?->isProvisional() && $pendingPayment)
            <p class="next-card-note">
                <x-icon name="clock" />
                <span>
                    <strong>Accès provisoire : encore {{ \App\Support\Duration::format(max(1, (int) ceil(now()->diffInSeconds($subscription->provisional_until) / 60)) * 60) }}</strong>
                    (jusqu'au {{ \App\Support\Duration::at($subscription->provisional_until, false) }}), pendant que notre équipe vérifie votre paiement.
                    <a href="{{ route('payment.show', $pendingPayment) }}">Voir mon paiement</a>
                </span>
            </p>
        @endif
    </section>

    {{-- Où en est l'apprenant dans le parcours : sous la prochaine étape, pour que son bouton reste dans le premier écran. --}}
    <x-stepper :labels="['Évaluation', 'Formule', 'Programme', 'Séances']" :current="$journeyStep" label="Votre parcours" />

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
            <div class="card-title"><span class="icon-bubble icon-bubble-accent"><x-icon name="award" /></span><h2 id="attestation-fresh-title">Bravo, niveau {{ $freshAttestation->level->value }} validé !</h2></div>
            <p>Votre attestation de niveau {{ $freshAttestation->level->value }} ({{ $freshAttestation->level->label() }}) est prête. Chacun peut vérifier qu'elle est authentique grâce à son code.</p>
            <a class="btn btn-outline btn-block" href="{{ route('attestation.download', $freshAttestation) }}"><x-icon name="download" /> Télécharger mon attestation</a>
            <a class="btn btn-outline btn-block" href="{{ \App\Support\ShareLinks::attestationUrl($freshAttestation) }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> Partager mon attestation</a>
        </section>
    @endif

    {{-- Abonné sans évaluation (réinitialisée par l'administrateur) : invitation juste après la prochaine étape. --}}
    @if ($needsAssessment && $subscription)
        <section class="card next-step rise" aria-labelledby="assessment-invite">
            <div class="card-title"><span class="icon-bubble icon-bubble-primary"><x-icon name="mic" /></span><h2 id="assessment-invite">Passez votre évaluation gratuite</h2></div>
            <p>{{ $assessmentMinutes }} minutes avec {{ \App\Support\Teachers\Teachers::names() }} pour mesurer votre niveau, puis une mini-leçon et vos questions.</p>
            {{-- Contour : le seul bouton orange reste celui de la prochaine étape ; un libellé différent pour une action différente. --}}
            <a href="{{ route('assessment.show') }}" class="btn btn-outline btn-block"><x-icon name="mic" /> Passer mon évaluation gratuite</a>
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
                <strong>Nous n'avons pas pu valider votre paiement du {{ $rejectedPayment->created_at->translatedFormat('j F') }}.</strong><br>
                @if ($rejectedPayment->rejection_reason)
                    Motif : {{ $rejectedPayment->rejection_reason }}<br>
                @endif
                <a href="{{ route('payment.show', $rejectedPayment) }}">Voir mon paiement et nous écrire</a>
            </div>
        </div>
    @endif

    @if ($grantEnding && ! $pendingPayment)
        <div class="alert alert-warning rise" role="status">
            <x-icon name="calendar" />
            <div>
                @if ($granted->isAmbassadorMonth())
                    <strong>Votre mois gratuit d'ambassadeur se termine {{ $granted->ends_at->isToday() ? 'aujourd\'hui' : 'demain' }}, le {{ \App\Support\Duration::at($granted->ends_at, false) }}.</strong>
                    Il est renouvelé chaque mois si vous respectez les conditions du programme.
                @else
                    <strong>Votre accès offert se termine {{ $granted->ends_at->isToday() ? 'aujourd\'hui' : 'demain' }}, le {{ \App\Support\Duration::at($granted->ends_at, false) }}.</strong>
                    Choisissez une formule pour continuer vos séances sans interruption.
                    <a class="btn btn-accent btn-block next-step" href="{{ route('payment.plans') }}">Choisir ma formule</a>
                @endif
            </div>
        </div>
    @endif

    @if ($renewalDue && ! $pendingPayment)
        <div class="alert alert-warning rise" role="status">
            <x-icon name="calendar" />
            <div>
                <strong>Votre formule se termine le {{ \App\Support\Duration::at($subscription->ends_at) }}.</strong>
                Renouvelez-la pour continuer vos séances sans interruption : la nouvelle période commencera à cette date.
                <a class="btn btn-outline btn-block next-step" href="{{ route('payment.plans') }}">Renouveler</a>
            </div>
        </div>
    @endif

    @if ($nextSubscription)
        <p class="muted">
            Prochaine formule déjà payée : {{ $nextSubscription->plan_name }}, du
            {{ $nextSubscription->starts_at->translatedFormat('j F Y') }} au {{ $nextSubscription->ends_at->translatedFormat('j F Y') }}.
        </p>
    @endif

    {{-- Choix du professeur : seulement quand au moins deux professeurs sont prêts (voix et visage). --}}
    <x-teacher-choice class="rise" />

    {{-- « Mes cours » : complément facultatif, après la prochaine étape et la séance orale du jour. --}}
    @if ($showCourses)
        <section class="card rise" aria-labelledby="courses-card-title" style="--i: 2">
            <div class="card-title">
                <span class="icon-bubble"><x-icon name="book" /></span>
                <h2 id="courses-card-title">Mes cours</h2>
            </div>
            <p>
                Un complément facultatif pour vos leçons d'anglais de l'école, de l'université ou de votre formation.
                {{ \App\Support\CourseFiles::offer() }} : {{ \App\Support\Teachers\Teachers::forUser(auth()->user())->name() }} vous aide à les comprendre et à vous exercer.
            </p>
            <p class="course-counter"><x-icon name="clock" /> <span>Pris sur votre temps du jour, partagé avec la séance orale.</span></p>
            <a href="{{ route('courses.index') }}" class="btn btn-outline btn-block"><x-icon name="arrow-right" /> Ouvrir Mes cours</a>
        </section>
    @endif

    <div class="stats stats-main">
        <div class="stat rise" style="--i: 2">
            <div class="label"><x-icon name="level" /> Mon niveau</div>
            {{-- Évaluation à (re)passer : aucun ancien niveau affiché comme niveau actuel. --}}
            @if ($user->level && ! $needsAssessment)
                <div class="value">{{ $user->level->value }}</div>
                <div class="detail">{{ $user->level->label() }} · <a href="{{ route('assessment.show') }}">Mon résultat</a></div>
            @elseif (! $needsAssessment)
                <div class="value">—</div>
                <div class="detail"><a href="{{ route('assessment.show') }}">Choisir mon niveau</a></div>
            @else
                <div class="value">—</div>
                <div class="detail">Pas encore évalué</div>
            @endif
        </div>

        <div class="stat rise" style="--i: 3">
            <div class="label"><x-icon name="money" /> Ma formule</div>
            @if ($subscription)
                <div class="value">{{ $subscription->plan_name }}</div>
                <div class="detail">
                    {{ $subscription->daily_minutes }} minutes par jour,
                    jusqu'au {{ $subscription->ends_at->translatedFormat('j F Y') }}
                    {{-- Renouveler ou changer de formule à tout moment (la fiche du site de Teacher Joe et de Teacher Rose le dit) ;
                         accès offert ou mois d'ambassadeur : choisir une formule payée. --}}
                    · <a href="{{ route('payment.plans') }}">{{ $subscription->isGranted() ? 'Choisir une formule' : 'Renouveler ou changer' }}</a>
                </div>
            @else
                <div class="value">Aucune</div>
                <div class="detail">Pas d'abonnement actif</div>
            @endif
        </div>

        <div class="stat rise" style="--i: 4">
            <div class="label"><x-icon name="clock" /> Temps restant aujourd'hui</div>
            @if ($remainingSeconds !== null)
                <div class="value">{{ \App\Support\Duration::format($remainingSeconds) }}</div>
                <div class="detail">sur {{ $subscription->daily_minutes }} minutes, séance orale et « Mes cours »</div>
            @else
                <div class="value">—</div>
                <div class="detail">Disponible avec un abonnement</div>
            @endif
        </div>

        <div class="stat rise" style="--i: 5">
            <div class="label"><x-icon name="chart" /> Ma progression</div>
            @if ($program)
                <div class="value">{{ $progress }} %</div>
                <div class="progress" role="progressbar" aria-label="Progression du niveau {{ $program->level->value }}" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"><span style="width: {{ $progress }}%"></span></div>
                <div class="detail">du niveau {{ $program->level->value }} · <a href="{{ route('program.show') }}">Mon programme</a></div>
            @else
                <div class="value">—</div>
                <div class="detail">Avec votre programme personnel</div>
            @endif
        </div>
    </div>

    {{-- Changer d'objectif, de profil ou de rythme sans perdre sa progression (ProgramAnswersController). --}}
    @if ($program)
        <p class="edit-goals reveal">
            <a class="btn btn-outline btn-block" href="{{ route('program.answers.edit', [$program, 1]) }}"><x-icon name="target" /> Modifier mes objectifs</a>
        </p>
    @endif

    @if ($assessment?->feedback)
        <section class="card next-step reveal">
            <div class="card-title"><span class="icon-bubble icon-bubble-accent"><x-icon name="badge-check" /></span><h2>L'avis de {{ $assessment->teacher()->name() }}</h2></div>
            <p>{{ $assessment->feedback }}</p>
        </section>
    @endif

    @if ($lastLevelTest?->passed === false && $program?->status === \App\Enums\ProgramStatus::Active)
        <section class="card next-step reveal">
            <h2>Résultat de votre bilan de niveau {{ $lastLevelTest->level->value }}</h2>
            <p>{{ $lastLevelTest->feedback }}</p>
            <p><strong>Unités à reprendre :</strong> {{ implode(', ', $lastLevelTest->units_to_review ?? []) }}. Elles ont été replacées dans votre calendrier.</p>
        </section>
    @endif

    @if ($program || $streak > 0)
        <section class="next-step">
            <h2 class="next-step">Mon suivi</h2>
            {{-- Deux colonnes égales ; « Séances faites » en troisième seulement quand il y en a. --}}
            <div class="stats {{ $lessonsDone > 0 ? '' : 'stats-pair' }}">
                @if ($lessonsDone > 0)
                    <div class="stat reveal">
                        <div class="label"><x-icon name="check-circle" /> Séances faites</div>
                        <div class="value">{{ $lessonsDone }}</div>
                        <div class="detail">{{ $lessonsDone > 1 ? 'séances orales terminées' : 'séance orale terminée' }}</div>
                    </div>
                @endif
                <div class="stat reveal">
                    <div class="label"><x-icon name="fire" /> Série en cours</div>
                    <div class="value">{{ $streak }} {{ $streak > 1 ? 'jours' : 'jour' }}</div>
                    <div class="detail">de séances consécutives</div>
                </div>
                <div class="stat reveal" style="--i: 1">
                    <div class="label"><x-icon name="edit" /> Erreurs à revoir</div>
                    <div class="value">{{ $openErrorsCount }}</div>
                    <div class="detail"><a href="{{ route('lessons.history') }}">Mes séances et mes erreurs</a></div>
                </div>
            </div>

            @if (collect($skills)->filter()->isNotEmpty())
                <div class="card next-step reveal">
                    <h3>Mes compétences <span class="muted small">(moyenne des 10 dernières séances, sur 5)</span></h3>
                    <ul class="skills-chart">
                        @foreach (\App\Enums\Skill::cases() as $skill)
                            @php
                                $score = $skills[$skill->value];
                            @endphp
                            <li title="{{ $skill->label() }} : {{ $score !== null ? number_format($score, 1, ',', '') : '—' }} sur 5">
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
                    <h3>Erreurs en cours</h3>
                    @foreach ($openErrors as $error)
                        <p class="error-item"><span class="wrong" lang="en">{{ $error->wrong }}</span> → <strong lang="en">{{ $error->correct }}</strong></p>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    @if ($attestations->isNotEmpty())
        <section class="card next-step reveal">
            <div class="card-title"><span class="icon-bubble icon-bubble-accent"><x-icon name="award" /></span><h2>Mes attestations de niveau</h2></div>
            @foreach ($attestations as $attestation)
                <p>
                    Niveau {{ $attestation->level->value }} ({{ $attestation->level->label() }}), le {{ $attestation->issued_at->translatedFormat('j F Y') }}
                    — <a href="{{ route('attestation.download', $attestation) }}"><x-icon name="download" /> Télécharger l'attestation</a>
                    — <a href="{{ \App\Support\ShareLinks::attestationUrl($attestation) }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> Partager mon attestation</a>
                </p>
            @endforeach
        </section>
    @endif

    <x-language-invite class="next-step reveal" />
    <x-invite-friend class="card next-step reveal" />

    <p class="center next-step"><a href="{{ route('account.edit') }}"><x-icon name="user" /> Mon compte et mon adresse e-mail</a></p>
    @if ($user->review()->exists())
        <p class="center"><a href="{{ route('reviews.edit') }}"><x-icon name="star" /> Modifier mon avis</a></p>
    @endif
    @if ($welcomeReplay)
        <p class="center welcome-replay"><a href="{{ route('welcome.show', ['reecouter' => 1]) }}"><x-icon name="play" /> Réécouter le message de bienvenue</a></p>
    @endif
</x-layout>
