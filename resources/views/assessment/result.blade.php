@php
    use App\Support\Asset;

    // Professeur de l'évaluation (Teacher Joe, ou Teacher Rose si elle a été choisie).
    $teacherModel = $assessment->teacher();
    $teacher = $teacherModel->name();
    // Niveau affiché : celui de l'évaluation (recommandé) ; un autre niveau choisi est signalé.
    $foundRank = $found ? $rank[$found->value] : null;
    $language = \App\Support\Languages\Languages::learning(auth()->user());
    $boardLang = \App\Support\Languages\Languages::targetOf(auth()->user());
@endphp

<x-layout title="Votre résultat" :description="__('Votre niveau d\':language après l\'évaluation gratuite avec :teacher.', ['language' => $language, 'teacher' => $teacher])">
    <section class="result-hero rise" aria-labelledby="niveau">
        <div class="result-teacher">
            <img src="{{ Asset::url($teacherModel->portrait()) }}" width="560" height="560" alt="{{ $teacher }}, {{ $teacherModel->pronoun() === 'elle' ? __("votre professeure d':language", ['language' => $language]) : __("votre professeur d':language", ['language' => $language]) }}">
        </div>
        <div class="result-main">
            @if ($found)
                <span class="eyebrow">{{ __('Évaluation terminée') }}</span>
                <h1 id="niveau">{{ __('Votre niveau :') }} <span class="result-level">{{ $found->value }}</span></h1>
                <p class="result-label">{{ $found->label() }}</p>
                @include('assessment.result-next')
                {{-- Partage volontaire du niveau réellement trouvé (App\Support\ShareLinks) : rien ne part sans ce toucher. --}}
                <div class="result-share">
                    <a class="btn btn-outline" href="{{ \App\Support\ShareLinks::levelUrl($found) }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> {{ __('Partager mon niveau sur WhatsApp') }}</a>
                    <p class="muted small">{{ __("Vous choisissez à qui l'envoyer dans WhatsApp.") }}</p>
                </div>
                @if ($assessment->feedback)
                    <div class="result-opinion">
                        <h2 class="result-opinion-title">{{ __("L'avis de :teacher", ['teacher' => $teacher]) }}</h2>
                        <p class="result-feedback">{{ $assessment->feedback }}</p>
                    </div>
                @endif

                {{-- Préparé à part : @json coupe son expression aux virgules. --}}
                @php($voiceWait = array_map(fn ($text) => __($text), config('platform.speech.messages')) + ['poll_seconds' => config('platform.speech.wait_poll_seconds'), 'late_seconds' => config('platform.speech.late_after_seconds'), 'give_up_seconds' => config('platform.speech.give_up_after_seconds')])
                <div class="result-voice" data-level-message
                     data-status-url="{{ route('assessment.voice.status') }}"
                     data-voice-wait="{{ Asset::url('js/voice-wait.js') }}"
                     data-wait='@json($voiceWait)'>
                    <button type="button" class="btn btn-outline" data-level-play aria-pressed="false">
                        <span data-play-label><x-icon name="play" /> {{ __('Écouter :teacher', ['teacher' => $teacher]) }}</span>
                        <span data-pause-label hidden><x-icon name="pause" /> {{ __('Mettre en pause') }}</span>
                    </button>
                    <audio preload="none" data-level-audio data-src="{{ route('assessment.voice') }}"></audio>
                    <p class="muted small" data-level-status role="status" hidden></p>
                </div>
                <details class="result-transcript" data-level-text>
                    <summary>{{ __('Lire le message de :teacher', ['teacher' => $teacher]) }}</summary>
                    <p>{{ $messageText }}</p>
                </details>
            @else
                <span class="eyebrow">{{ __('Évaluation terminée') }}</span>
                <h1 id="niveau">{{ __("Nous n'avons pas pu mesurer votre niveau") }}</h1>
                @php($helpWhatsapp = \App\Support\SiteSettings::contact()['whatsapp'] ?? null)
                <p class="result-feedback">{{ __("L'évaluation s'est arrêtée avant que :teacher ait assez entendu votre :language.", ['teacher' => $teacher, 'language' => $language]) }}</p>
                @include('assessment.result-next')
                @if ($helpWhatsapp)
                    <p class="muted small result-help">{{ __('Une question ? Notre équipe vous répond sur WhatsApp.') }}</p>
                    {{-- Évaluation interrompue : écrire directement à l'équipe (numéro WhatsApp des Réglages, sinon de la configuration). --}}
                    <a class="btn btn-whatsapp result-whatsapp" href="{{ \App\Support\WhatsApp::url($helpWhatsapp, 'Bonjour '.config('platform.name').', mon évaluation gratuite s\'est arrêtée avant la fin. ') }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> {{ __('Écrire sur WhatsApp') }}</a>
                @endif
            @endif
        </div>
    </section>

    {{--
        Sans abonnement : « Voici votre première leçon », le tableau de la première leçon du niveau (unité 1, leçon 1 ;
        App\Support\Curriculum\LessonBoards::firstLesson), juste au-dessus des formules. Affichage seulement.
    --}}
    @if ($firstLesson)
        <section class="section-tight first-lesson reveal" aria-labelledby="premiere-lecon">
            <span class="eyebrow">{{ __('Niveau') }} {{ $lessonLevel->value }}</span>
            <h2 id="premiere-lecon">{{ __('Voici votre première leçon avec :teacher', ['teacher' => $teacher]) }}</h2>
            <p class="muted">{{ __('Au tableau, les phrases et les mots de votre première séance. :teacher vous les enseigne un par un, vous les répétez, puis vous les utilisez dans une conversation.', ['teacher' => $teacher]) }}</p>
            <div class="board board-preview">
                <div class="board-head">
                    <span class="board-label"><x-icon name="list" /> {{ __('Tableau') }}</span>
                    <span class="board-phase">{{ __('Leçon') }} 1</span>
                </div>
                <div class="board-body">
                    <p class="board-title">{{ $firstLesson['title'] }}</p>
                    @if ($firstLesson['phrases'] !== [])
                        <p class="board-heading">{{ __('Phrases clés') }}</p>
                        <ul class="board-list">
                            @foreach (array_slice($firstLesson['phrases'], 0, 4) as $phrase)
                                <li class="board-item">
                                    <span class="board-en" lang="{{ $boardLang }}">{{ $phrase['en'] }}</span>
                                    @if ($phrase['fr'] ?? $phrase['use'] ?? null)
                                        <span class="board-fr">{{ $phrase['fr'] ?? $phrase['use'] }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    @if ($firstLesson['vocabulary'] !== [])
                        <p class="board-heading">{{ __('Vocabulaire') }}</p>
                        <ul class="board-words">
                            @foreach (array_slice($firstLesson['vocabulary'], 0, 6) as $word)
                                <li class="board-item">
                                    <span class="board-en" lang="{{ $boardLang }}">{{ $word['en'] }}</span>
                                    @if ($word['fr'])
                                        <span class="board-fr">{{ $word['fr'] }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- Accès déjà ouvert : formules repliées sous « Voir les formules ». Sans abonnement : bien visibles. --}}
    @if ($hasSubscription)
        <details class="plans-fold reveal">
            <summary class="btn btn-outline btn-block">{{ __('Voir les formules') }}</summary>
    @endif
    <section class="section-tight" aria-labelledby="formules">
        <span class="eyebrow">{{ __('Votre prochaine étape') }}</span>
        <h2 id="formules">{{ __("Commencez votre programme :level dès aujourd'hui", ['level' => $chosen?->value ?? $found?->value]) }}</h2>
        <p class="muted">
            {{-- Séances du jour : le professeur CHOISI par l'élève ; sans choix, celui de son évaluation. --}}
            @php($dailyTeacher = filled(auth()->user()?->getAttributes()['teacher'] ?? null) ? \App\Support\Teachers\Teachers::forUser(auth()->user()) : $teacherModel)
            {{ __("Chaque jour, une séance orale avec :teacher, à votre niveau : :pronoun vous fait parler, corrige vos erreurs et les reprend aux séances suivantes. Plus vous commencez tôt, plus vite l':language devient une habitude.", ['teacher' => $dailyTeacher->name(), 'pronoun' => __($dailyTeacher->pronoun()), 'language' => $language]) }}
        </p>
        @include('assessment.plans')
        <p class="muted small next-step"><x-icon name="book" /> {{ __("Chaque formule comprend aussi l'aide à vos cours d':language (« Mes cours »), en plus de l'oral.", ['language' => $language]) }}</p>
        <p class="muted small next-step">{{ __('Paiement par Mobile Money depuis votre téléphone. Vous choisissez ensuite vos jours de séance.') }}</p>
    </section>
    @if ($hasSubscription)
        </details>
    @endif

    @if ($canChoose)
        <section class="section-tight" aria-labelledby="autre-niveau">
            <details class="card level-picker" @if ($errors->has('level')) open @endif>
                <summary><h2 id="autre-niveau">{{ __('Choisir un autre niveau') }}</h2></summary>
                <p class="muted">
                    {{ __('Votre programme sera construit au niveau choisi.') }}
                    @if ($found) {{ __('Le niveau recommandé est celui de votre évaluation.') }} @endif
                </p>
                <form method="POST" action="{{ route('assessment.level') }}" class="level-choice">
                    @csrf
                    @method('PUT')
                    <div class="level-options">
                        @foreach ($levels as $level)
                            @php($higher = $foundRank !== null && $rank[$level->value] > $foundRank)
                            <label class="level-option">
                                <input type="radio" name="level" value="{{ $level->value }}" @checked(($chosen ?? $found) === $level) @if ($higher) data-higher @endif>
                                <span class="level-option-body">
                                    <strong>{{ $level->value }}</strong>
                                    <span>{{ $level->label() }}</span>
                                    @if ($found === $level)
                                        <span class="badge badge-accent">{{ __('Recommandé') }}</span>
                                    @endif
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('level') <p class="error">{{ $message }}</p> @enderror
                    <div class="alert alert-warning level-warning" role="note">
                        <x-icon name="alert" />
                        <div><strong>{{ __('Attention : ce niveau est plus élevé que celui de votre évaluation.') }}</strong> {{ __("Les séances risquent d'aller trop vite pour vous. Vous pourrez revenir au niveau recommandé tant que votre programme n'est pas construit.") }}</div>
                    </div>
                    <button type="submit" class="btn btn-outline">{{ __('Enregistrer ce niveau') }}</button>
                </form>
            </details>
        </section>
    @endif

    <x-review-invite class="section-tight reveal" />

    <x-invite-friend class="card section-tight reveal" />

    <script type="module" src="{{ Asset::url('js/level-message.js') }}"></script>
</x-layout>
