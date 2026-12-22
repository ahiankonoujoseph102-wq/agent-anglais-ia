{{-- Écran de conversation vocale, commun à l'évaluation et à la séance du jour. --}}
@php
    // Professeur de la séance (contrôleur ; sinon le professeur par défaut, Teacher Joe) : nom, voix, personnage.
    $teacher ??= \App\Support\Teachers\Teachers::default();
    $teacherName = $teacher->name();
    $teacher3d = \App\Support\Avatar::enabled($teacher);

    // Réglages audio lus par public/js/live-session.js (config/platform.php → live).
    $audio = [
        'echo_cancellation' => (bool) config('platform.live.echo_cancellation'),
        'echo_cancellation_android' => (bool) config('platform.live.echo_cancellation_android'),
        'noise_suppression_android' => (bool) config('platform.live.noise_suppression_android'),
        'voice_gain' => (float) config('platform.live.voice_gain'),
        'silent_mic_seconds' => (int) config('platform.live.silent_mic_seconds'),
        'mic_boost' => config('platform.live.mic_boost.enabled') ? [
            'max' => (float) config('platform.live.mic_boost.max'),
            'target' => (float) config('platform.live.mic_boost.target'),
            'floor' => (float) config('platform.live.mic_boost.floor'),
            'noiseCeiling' => (float) config('platform.live.mic_boost.noise_ceiling'),
        ] : null,
        // Fin de tour signalée par le navigateur : jamais avant que le silence attendu selon le niveau soit passé
        // (sinon un débutant qui cherche ses mots serait coupé par le navigateur lui-même).
        // « Séance plus rapide » (Réglages, FastReplies) : silence plus court et marge d'une demi-seconde.
        'end_of_turn_seconds' => max((float) config('platform.live.end_of_turn_seconds'), \App\Support\Gemini\TeacherSetup::silenceMs(auth()->user() ? \App\Support\Gemini\TeacherSetup::paceLevel($mode === 'assessment' ? 'assessment' : 'lesson', auth()->user()) : 'unknown', auth()->user()) / 1000 + (\App\Support\Live\FastReplies::isOnFor(auth()->user()) ? (float) config('platform.live.fast_end_of_turn_margin') : 1)),
        'end_of_turn_silence_seconds' => (float) config('platform.live.end_of_turn_silence_seconds'),
        'instant_seconds' => (float) config('platform.live.instant_seconds'),
        'no_answer_seconds' => (float) config('platform.live.no_answer_seconds'),
        'stuck_seconds' => (float) config('platform.live.stuck_seconds'),
        'stuck_reconnect_seconds' => (float) config('platform.live.stuck_reconnect_seconds'),
        'voice_stuck_seconds' => (float) config('platform.live.voice_stuck_seconds'),
        'voice_gap_hold_seconds' => (float) config('platform.live.voice_gap_hold_seconds'),
        'greeting_wait_seconds' => (float) config('platform.live.greeting_wait_seconds'),
        'messages' => array_map(fn ($text) => strtr($text, [':teacher' => $teacherName, ':rule' => config('platform.live.disconnect_rule')]), config('platform.live.messages')),
    ] + \App\Support\Live\VoiceClarity::clientConfig(auth()->user(), request()->query(\App\Support\Live\VoiceClarity::QUERY));
    // Équipe seulement : comparer le son actuel et la voix plus nette sur cette même page.
    $voiceCompare = auth()->user()?->isStaff() ? $audio['voice_mode'] : null;

    // LA SUITE à la fin de la conversation (<x-next-step>, montrée par live-session.js, avant le résumé) :
    // UN bouton orange, une phrase qui dit ce qui attend l'élève, les retours en liens discrets.
    // Séance d'essai gratuite en cours (séance du jour, « Mes cours ») : la suite propose les formules.
    $onTrial = in_array($mode, ['lesson', 'course'], true) && auth()->user()?->activeSubscription?->isTrial();
    $next = match (true) {
        $onTrial => ['title' => 'Séance d\'essai terminée. Bravo !', 'text' => 'Pour continuer chaque jour avec '.$teacherName.', choisissez une formule : votre programme et votre résumé vous attendent.', 'href' => route('payment.plans'), 'label' => 'Choisir ma formule', 'icon' => null],
        // Évaluation d'un élève qui n'a jamais payé ni essayé : son résultat, puis la séance d'essai gratuite.
        $mode === 'assessment' && ! auth()->user()?->activeSubscription && auth()->user() && \App\Support\Trial::enabled() && \App\Support\Trial::neverPaidNorTried(auth()->user())
            => ['title' => 'Évaluation terminée', 'text' => 'Votre niveau est enregistré. Découvrez maintenant un vrai cours : '.\App\Support\Trial::minutes().' minutes offertes avec '.$teacherName.'.', 'href' => $urls['done'], 'label' => 'Voir mon résultat et mon essai gratuit', 'icon' => null],
        default => null,
    } ?? match ($mode) {
        'assessment' => auth()->user()?->activeSubscription
            ? ['title' => 'Évaluation terminée', 'text' => 'Votre niveau est enregistré : retrouvez votre programme dans votre espace.', 'href' => route('dashboard'), 'label' => 'Aller à mon espace', 'icon' => null]
            : ['title' => 'Évaluation terminée', 'text' => 'Choisissez votre formule pour commencer votre programme avec '.$teacherName.'.', 'href' => route('payment.plans'), 'label' => 'Choisir ma formule', 'icon' => null],
        // Séance du jour et « Mes cours » : fin claire, retour à « Mon espace » ; le reste en lien discret.
        'lesson' => ['title' => 'Séance terminée. À demain !', 'text' => 'Bravo pour cette séance. Votre résumé est juste en dessous ; votre prochaine leçon vous attend dans votre programme.', 'href' => route('dashboard'), 'label' => 'Revenir à mon espace', 'icon' => null],
        'course' => ['title' => 'Séance terminée. À demain !', 'text' => 'Votre document de révision se prépare : vous le trouverez sur la page de la leçon dans quelques minutes.', 'href' => route('dashboard'), 'label' => 'Revenir à mon espace', 'icon' => null],
        'level_test' => ['title' => 'Bilan terminé', 'text' => 'Votre résultat est enregistré : la suite vous attend dans votre programme.', 'href' => route('program.show').'#suite', 'label' => 'Voir mon programme', 'icon' => null],
        default => null,
    };
    $nextBack = match ($mode) {
        'assessment' => ['href' => $urls['done'], 'label' => 'Voir mon résultat complet'],
        'course' => ['href' => $urls['done'].'#documents', 'label' => 'Voir mon document de révision'],
        'lesson' => ['href' => route('program.show').'#suite', 'label' => 'Voir ma prochaine leçon'],
        'level_test' => ['href' => route('dashboard'), 'label' => 'Retour à mon espace'],
        default => null,
    };
    // Invitation à installer l'application : à la fin de l'évaluation et de la toute première séance.
    $installHint = $mode === 'assessment'
        || ($mode === 'lesson' && ! auth()->user()?->lessons()->where('used_seconds', '>=', (int) config('teacher.working_together.held_seconds', 120))->exists());
@endphp
<x-layout :title="$title" focus>
    <div id="live" class="live"
         data-mode="{{ $mode }}"
         data-stop-confirm='@json(\App\Support\Confirmation::for('conversation.stop'))'
         data-urls='@json($urls)'
         data-worklet="{{ \App\Support\Asset::url('js/pcm-capture-worklet.js') }}"
         data-mic-gate="{{ \App\Support\Asset::url('js/mic-gate.js') }}"
         data-token-usage="{{ \App\Support\Asset::url('js/token-usage.js') }}"
         data-pcm-audio="{{ \App\Support\Asset::url('js/pcm-audio.js') }}"
         data-mic-input="{{ \App\Support\Asset::url('js/mic-input.js') }}"
         data-voice-clarity="{{ \App\Support\Asset::url('js/voice-clarity.js') }}"
         data-conversation-end="{{ \App\Support\Asset::url('js/conversation-end.js') }}"
         data-teacher-cues="{{ \App\Support\Asset::url('js/teacher-cues.js') }}"
         data-live-gemini="{{ \App\Support\Asset::url('js/live-gemini.js') }}"
         data-live-openai="{{ \App\Support\Asset::url('js/live-openai.js') }}"
         data-transcript="{{ \App\Support\Asset::url('js/transcript.js') }}"
         data-turn-watch="{{ \App\Support\Asset::url('js/turn-watch.js') }}"
         data-answer-hint="{{ \App\Support\Asset::url('js/answer-hint.js') }}"
         data-lesson-board="{{ \App\Support\Asset::url('js/lesson-board.js') }}"
         data-audio='@json($audio)'
         @if ($teacher3d)
             data-teacher-view="{{ \App\Support\Avatar::asset('js/teacher-view.js') }}"
             data-teacher3d='@json(\App\Support\Avatar::clientConfig($teacher))'
         @endif
         @if (\App\Support\SessionRecording::enabled($mode))
             data-recorder="{{ \App\Support\Asset::url('js/session-recorder.js') }}"
             data-recording='{{ json_encode(\App\Support\SessionRecording::clientConfig($mode, auth()->user(), $teacher)) }}'
             data-video-guard="{{ \App\Support\Asset::url('js/video-guard.js') }}"
             data-video-leave='@json(\App\Support\Confirmation::for('video.leave'))'
         @endif
         {{-- Professeur 3D attendu : emplacement de chargement, jamais le visage simple avant lui (teacher-view.js). --}}
         data-teacher="{{ $teacher3d ? 'loading' : 'svg' }}"
         data-phase="intro"
         data-teacher-name="{{ $teacherName }}">

        <div class="live-head">
            <h1>{{ $title }}</h1>
        </div>

        {{-- Colonne du professeur (à gauche en paysage et sur ordinateur). --}}
        <div class="live-stage">
            <div class="teacher" aria-hidden="true">
                @if ($teacher->face() === 'rose')
                    @include('live.face-rose')
                @else
                    <svg viewBox="0 0 200 250" class="face" role="img">
                        {{-- Tenue de Teacher Joe : gilet bleu nuit, chemise blanche, cravate orange. --}}
                        <path d="M16 250 Q20 206 72 194 L128 194 Q180 206 184 250 Z" class="face-vest"/>
                        <path d="M78 194 L100 236 L122 194 Z" class="face-shirt"/>
                        <path d="M94 200 L106 200 L110 236 L100 246 L90 236 Z" class="face-tie"/>
                        <circle cx="100" cy="100" r="88" class="face-skin"/>
                        <path d="M30 78 Q40 18 100 16 Q160 18 170 78 Q150 50 100 48 Q50 50 30 78 Z" class="face-hair"/>
                        <g class="face-eyes">
                            <ellipse cx="70" cy="92" rx="9" ry="10"/>
                            <ellipse cx="130" cy="92" rx="9" ry="10"/>
                        </g>
                        <path d="M56 72 Q70 64 84 72 M116 72 Q130 64 144 72" class="face-brows"/>
                        <ellipse id="mouth" cx="100" cy="142" rx="24" ry="3" class="face-mouth"/>
                    </svg>
                @endif
                {{-- Professeur 3D : chargé en arrière-plan, remplace le visage SVG une fois prêt. --}}
                <div id="teacher3d" class="teacher3d-stage"></div>
                <div id="teacher3d-loading" class="teacher3d-loading teacher-wait" role="status" hidden>
                    <span class="teacher-wait-dots" aria-hidden="true"><span></span><span></span><span></span></span>
                    <p class="teacher-wait-title">{{ $teacherName }} arrive…</p>
                    <p class="teacher-wait-text">Patientez un instant.</p>
                    <progress max="100" value="0" aria-hidden="true"></progress>
                </div>
            </div>
            {{-- Problème de connexion ou professeur qui ne répond plus : le message s'affiche SUR le professeur, là où
                 l'élève regarde (jamais seulement plus bas dans la page). --}}
            <div id="stage-alert" class="stage-alert" role="alert" hidden>
                <x-icon name="wifi-off" />
                <div>
                    <p id="stage-alert-text"></p>
                    <button type="button" id="stage-alert-resume" class="btn btn-accent" hidden><x-icon name="refresh" /> Reprendre la séance</button>
                </div>
            </div>
            <button type="button" id="teacher3d-toggle" class="btn btn-link teacher3d-toggle" hidden></button>

            @if ($mode === 'lesson')
                {{-- Changement de temps de la séance (pratique, conversation, bilan) : bref bandeau, aucun bouton. --}}
                <p id="phase-note" class="phase-note" role="status" hidden><x-icon name="arrow-right" /> <span data-phase-note-text></span></p>
            @endif

            {{-- Séance du jour : le tableau, sous Teacher Joe sur téléphone (replié), déplacé à droite sur grand écran. --}}
            @if (! empty($board))
                <div id="board-home"><x-live-board :board="$board" :translations="$boardTranslations ?? 'show'" :teacher-name="$teacherName" /></div>
            @else
                {{-- Évaluation : le tableau de la mini-leçon personnelle y apparaît après le verdict (live-session.js). --}}
                <div id="board-home"></div>
            @endif

            {{-- Ordinateur (900 pixels et plus) : sous Teacher Joe, les conseils avant le début, puis la transcription
                 (live-session.js y déplace #subtitles). Caché sur téléphone et en paysage : rien n'y change. --}}
            <div id="stage-notes" class="live-stage-notes">
                <ul class="intro-tips stage-tips">@include('live.tips')</ul>
            </div>
        </div>

        {{-- Colonne des commandes. Avant le début : « Commencer » tout de suite sous le professeur. --}}
        <div class="live-panel">
            <div id="error" class="alert alert-error" role="alert" hidden></div>
            {{-- Professeur injoignable (aucun fournisseur) : écrire à l'équipe. --}}
            @php($helpWhatsapp = \App\Support\SiteSettings::contact()['whatsapp'] ?? null)
            @if ($helpWhatsapp)
                <a id="whatsapp-help" class="btn btn-whatsapp btn-block" href="{{ \App\Support\WhatsApp::url($helpWhatsapp) }}" target="_blank" rel="noopener" hidden><x-icon name="whatsapp" /> Écrire sur WhatsApp</a>
            @endif

            @if ($next)
                <x-next-step hidden :title="$next['title']" :text="$next['text']" :href="$next['href']" :label="$next['label']" :icon="$next['icon']">
                    @if ($nextBack)<a href="{{ $nextBack['href'] }}">{{ $nextBack['label'] }}</a>@endif
                    @if ($installHint)<x-install-hint :teacher-name="$teacherName" />@endif
                    {{-- Fin de la séance du jour : réviser tout de suite à voix haute (rien sur le temps du jour). --}}
                    @if ($mode === 'lesson' && \App\Support\Practice\PracticeAudio::enabled())
                        <p class="small"><x-icon name="headphones" /> <a href="{{ route('practice.latest') }}">Réviser à voix haute ce que vous venez d'apprendre</a></p>
                    @endif
                    {{-- Fin d'une séance : le bon moment pour un avis (élève qui n'en a pas encore laissé). --}}
                    @if (in_array($mode, ['lesson', 'course'], true) && \App\Support\Reviews\Reviews::shouldInvite(auth()->user()))
                        <p class="small"><x-icon name="star" /> <a href="{{ route('reviews.edit') }}">Donner mon avis sur cette séance</a>@if (($reviewMinutes = intdiv(\App\Support\Reviews\TimeBonuses::seconds(), 60)) > 0) : {{ $reviewMinutes }} minutes offertes, quelle que soit votre note.@endif</p>
                    @endif
                </x-next-step>
            @endif

            {{--
                Avant « Commencer » : le bouton tout de suite sous Teacher Joe (visible sans défiler, même à 360 × 640),
                UNE ligne courte, puis « Enregistrer ma séance » (placé juste après #start-block par live-session.js),
                et tout le reste replié sous « Avant de commencer ».
            --}}
            <div id="intro" class="card intro-card">
                <div id="start-block" class="start-block">
                    <button type="button" id="start" class="btn btn-accent btn-block btn-lg"><x-icon name="play" /> Commencer</button>
                    <p class="intro-text">{{ $intro }}</p>
                    <p class="intro-mic-line"><x-icon name="mic" /> <span>Touchez « Autoriser » quand le téléphone demande le micro.</span></p>
                    {{-- Séance du jour et « Mes cours » : le professeur choisi, et « Changer » (jamais pendant une séance commencée). --}}
                    @if (in_array($mode, ['lesson', 'course'], true) && ($switchBack ?? null))
                        <x-teacher-switch :teacher="$teacher" :back="$switchBack" />
                    @endif
                    {{-- Évaluation pas encore commencée : avec quel professeur (Teacher Joe choisi d'avance). --}}
                    @if ($mode === 'assessment' && ($assessmentChoice ?? false))
                        <x-assessment-teacher :teacher="$teacher" />
                    @endif
                    {{-- Équipe seulement (jamais un élève) : comparer les deux rendus de la même voix. --}}
                    @if ($voiceCompare)
                        <p class="small muted voice-compare" id="voice-compare">
                            Son de la voix : <strong>{{ $voiceCompare === 'clear' ? 'plus net' : 'actuel' }}</strong> ·
                            <a href="{{ request()->fullUrlWithQuery([\App\Support\Live\VoiceClarity::QUERY => $voiceCompare === 'clear' ? 'actuel' : 'net']) }}">Essayer le son {{ $voiceCompare === 'clear' ? 'actuel' : 'plus net' }}</a>
                        </p>
                    @endif
                </div>
                {{-- Pendant la connexion : « Teacher Joe arrive… », indicateur discret. --}}
                <p id="arriving" class="live-arriving" role="status"><span class="live-arriving-dots" aria-hidden="true"><span></span><span></span><span></span></span> {{ $teacherName }} arrive…</p>
                @include('live.before-start')
            </div>

            <div class="live-bar">
                <div>
                    {{-- « Mini-leçon et questions » après l'annonce du niveau (évaluation), avec le temps restant de ce moment. --}}
                    <div class="label"><x-icon name="clock" /> <span id="timer-label">Temps restant</span></div>
                    <div id="timer" class="timer" aria-live="off">{{ sprintf('%d:%02d', intdiv($remainingSeconds, 60), $remainingSeconds % 60) }}</div>
                </div>
                <div id="status" class="live-status" role="status">Prêt</div>
            </div>

            {{-- Tour de parole : « Teacher Joe parle… », « À vous de parler », « Un instant… ». --}}
            <div id="turn" class="live-turn" data-turn="listening" role="status" aria-live="polite" hidden>
                <span class="live-turn-dot" aria-hidden="true"></span>
                <span id="turn-text"></span>
            </div>

            {{-- Aucune réponse 8 secondes après la fin de la parole : connexion lente, puis « Relancer » (turn-watch.js). --}}
            <div id="wait-note" class="alert alert-warning live-wait" role="status" hidden>
                <x-icon name="hourglass" />
                <div>
                    <p id="wait-text"></p>
                    <button type="button" id="nudge" class="btn btn-accent" hidden><x-icon name="refresh" /> Relancer {{ $teacherName }}</button>
                </div>
            </div>

            {{-- Micro : témoin de niveau et choix du micro (plusieurs micros : téléphone, Bluetooth, écouteurs). --}}
            <div id="mic-panel" class="mic-panel" hidden>
                <div class="mic-meter" title="Niveau de votre micro" aria-hidden="true">
                    <x-icon name="mic" />
                    <span class="mic-meter-track"><span id="mic-level" class="mic-meter-bar"></span></span>
                </div>
                <label id="mic-choice" class="mic-choice" hidden>
                    <span>Micro utilisé</span>
                    <select id="mic-select"></select>
                </label>
            </div>

            <div id="mic-warning" class="alert alert-warning" role="alert" hidden>
                <x-icon name="mic-off" />
                <div>Nous ne vous entendons pas. Vérifiez votre micro. Si des écouteurs ou une enceinte Bluetooth sont connectés, portez-les ou déconnectez-les.</div>
            </div>

            <div id="pause-note" class="alert alert-warning" hidden>
                <x-icon name="clock" />
                <div><strong>Le temps continue pendant la pause.</strong> Au-delà de {{ \App\Support\Duration::format((int) config('platform.live.pause_max_seconds')) }}, la conversation se termine.</div>
            </div>

            {{-- Grand écran (et téléphone couché) : le tableau vient ici, à côté de Teacher Joe. --}}
            <div id="board-wide"></div>

            <div id="controls" class="live-controls" hidden>
                <button type="button" id="interrupt" class="btn btn-accent btn-lg live-control live-control-wide" hidden>
                    <x-icon name="hand" /> Interrompre {{ $teacher->theTeacher() }}
                </button>
                <button type="button" id="pause" class="btn btn-lg live-control" aria-pressed="false">
                    <span class="live-control-off"><x-icon name="pause" /> Pause</span>
                    <span class="live-control-on" hidden><x-icon name="play" /> Reprendre</span>
                </button>
                <button type="button" id="mute" class="btn btn-outline btn-lg live-control" aria-pressed="false">
                    <span class="live-control-off"><x-icon name="mic-off" /> Couper le micro</span>
                    <span class="live-control-on" hidden><x-icon name="mic" /> Réactiver le micro</span>
                </button>
            </div>

            {{-- Abonné payant sans adresse e-mail : le professeur la demande au début de la séance, l'élève l'écrit ici
                 sans quitter la séance (live-session.js prévient le professeur une fois enregistrée). --}}
            @if ($askEmail ?? false)
                <section id="email-ask" class="card email-ask" aria-labelledby="email-ask-title">
                    <h2 id="email-ask-title"><x-icon name="mail" /> Votre adresse e-mail</h2>
                    <p class="muted small">Pour recevoir vos rappels avant chaque séance et ne plus rater vos cours.</p>
                    <form id="email-ask-form" method="POST" action="{{ route('lesson.email') }}" novalidate>
                        @csrf
                        <x-input name="email" label="Votre adresse e-mail" type="email" inputmode="email" autocomplete="email" />
                        <button type="submit" class="btn btn-accent btn-block">Enregistrer</button>
                    </form>
                    <p id="email-ask-error" class="error" role="alert" hidden></p>
                    <p id="email-ask-done" class="email-ask-done" role="status" hidden><x-icon name="check-circle" /> <span>Merci, votre adresse e-mail est enregistrée.</span></p>
                </section>
            @endif

            @if (\App\Support\SessionRecording::enabled($mode))
                {{-- « Enregistrer ma séance » : vidéo fabriquée sur le téléphone (session-recorder.js), jamais envoyée.
                     Caché sans JavaScript ; affiché seulement si le navigateur sait enregistrer. --}}
                <section id="recorder" class="recorder" aria-label="Enregistrer ma séance" hidden>
                    <button type="button" id="record-start" class="btn btn-outline btn-block" aria-pressed="false"><x-icon name="video" /> Enregistrer ma séance</button>
                    <p id="record-armed" class="recorder-armed" hidden>L'enregistrement commencera dès que vous toucherez « Commencer ».</p>
                    <div id="record-live" class="recorder-live" role="status" hidden>
                        <span class="recorder-dot" aria-hidden="true"></span>
                        <span>Enregistrement en cours <span id="record-time">0:00</span></span>
                        <button type="button" id="record-stop" class="btn btn-light recorder-stop"><x-icon name="stop" /> Arrêter l'enregistrement</button>
                    </div>
                    {{-- Vidéo prête : rappel visible tant qu'elle n'est pas téléchargée (et confirmation avant de quitter, video-guard.js). --}}
                    <p id="record-ready" class="recorder-ready" role="status" hidden><x-icon name="download" /> <span>Votre vidéo est prête. Téléchargez-la avant de quitter cette page.</span></p>
                    <a id="record-download" class="btn btn-lg btn-block" href="#" hidden><x-icon name="download" /> Télécharger ma vidéo <span class="recorder-size">(<span id="record-size"></span>)</span></a>
                    <p id="record-saved" class="recorder-saved" role="status" hidden><x-icon name="check-circle" /> <span>Vidéo téléchargée : retrouvez-la dans l'application Fichiers de votre téléphone, dossier « Téléchargements ».</span></p>
                    <p class="recorder-note">La vidéo montre {{ $teacherName }}, le tableau, et on y entend vos deux voix. Elle reste sur votre téléphone : elle n'est jamais envoyée à {{ config('platform.name') }}. Elle s'arrête avec la séance : téléchargez-la avant de quitter la page.</p>
                    <x-recording-share />
                </section>
                <p id="record-unsupported" class="recorder-note" hidden>Cet appareil ne permet pas d'enregistrer la séance en vidéo. Votre séance fonctionne normalement.</p>
            @endif

            <div id="subtitles-home"><div id="subtitles" class="subtitles" aria-live="polite" hidden>{{-- Repère visible : la transcription, à lire en écoutant (premier enfant, jamais retiré par live-session.js). --}}<p class="subtitles-hint"><x-icon name="messages" /> <span>Tout ce que nous disons s'écrit ici : écoutez {{ $teacherName }} et lisez en même temps, ses phrases et les vôtres.</span> <x-icon name="chevron-down" /></p></div></div>

            <div id="outcome" class="card" hidden></div>

            @if ($mode === 'assessment')
                {{-- Affiché sous le résultat de l'évaluation : le professeur dit d'y toucher le bouton orange. --}}
                <section id="plans-offer" class="plans-offer" hidden>
                    <h2>Continuez avec {{ $teacherName }} : choisissez votre formule</h2>
                    @include('assessment.plans')
                </section>
            @endif

            <div class="live-actions">
                <button type="button" id="resume" class="btn btn-block btn-lg" hidden><x-icon name="refresh" /> Reprendre la séance</button>
                <button type="button" id="stop" class="btn btn-light btn-block" hidden>Terminer</button>
                <a id="back" href="{{ $urls['done'] }}" @class(['btn btn-block', 'btn-light' => $mode !== 'assessment']) hidden>{{ match ($mode) { 'assessment' => 'Voir mon résultat complet', 'course' => 'Retour à ma leçon', default => 'Retour à mon espace' } }}</a>
            </div>

            {{-- Évaluation, séance du jour, « Mes cours » : ce que l'élève peut dire pour demander de l'aide. En bas de la
                 colonne : sur téléphone, les sous-titres, le résultat et les formules passent avant. --}}
            @if (in_array($mode, ['assessment', 'lesson', 'course'], true))
                <x-useful-phrases :open="$usefulPhrasesOpen ?? false" :teacher-name="$teacherName" />
            @endif
        </div>
    </div>

    <script type="module" src="{{ \App\Support\Asset::url('js/live-session.js') }}"></script>
</x-layout>
