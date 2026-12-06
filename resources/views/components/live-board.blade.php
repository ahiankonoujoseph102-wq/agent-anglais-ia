{{--
    TABLEAU de la séance du jour (App\Support\Curriculum\LessonBoards) : étape en cours (Leçon, Pratique, Conversation,
    Bilan) et éléments qui s'allument quand Teacher Joe en parle (public/js/lesson-board.js). Téléphone : sous Teacher Joe,
    replié avant la séance, OUVERT dès qu'elle commence (live-session.js) ; l'élément dont il parle vient tout seul au
    milieu du tableau, avec une flèche (aucun défilement à faire) ; ordinateur et téléphone couché : dans la colonne de
    droite, ouvert. Traductions : visibles en A1 et A2, discrètes en B1, masquées ensuite (case « Voir les traductions »).
    En bas : le piège du jour des francophones (programme officiel).
--}}
@props(['board', 'translations' => 'show', 'teacherName' => config('avatar.model.name')])
@php($boardLang = \App\Support\Languages\Languages::targetOf(auth()->user()))

<details id="board" class="board" data-translations="{{ $translations }}" data-phase="lesson">
    <summary class="board-head">
        <span class="board-label"><x-icon name="list" /> {{ __('Tableau') }}</span>
        <span class="board-phase" data-board-phase>{{ __('Leçon') }}</span>
        <span class="board-now" data-board-now aria-live="polite"></span>
    </summary>
    <div class="board-body">
        <p class="board-follow"><x-icon name="chevron-down" /> {{ __("Suivez au tableau : ce que dit :teacher s'allume en orange.", ['teacher' => $teacherName]) }}</p>
        <h2 class="board-title" lang="{{ $boardLang }}">{{ $board['title'] }}</h2>

        @if ($translations !== 'show')
            <label class="board-toggle"><input type="checkbox" data-board-translations> {{ __('Voir les traductions') }}</label>
        @endif

        @if ($board['phrases'] !== [])
            <h3 class="board-heading">{{ __('Phrases clés') }}</h3>
            <ul class="board-list">
                @foreach ($board['phrases'] as $i => $phrase)
                    <li class="board-item" data-board-item="p{{ $i }}" data-kind="phrase" data-say="{{ $phrase['en'] }}">
                        <span class="board-en" lang="{{ $boardLang }}">{{ $phrase['en'] }}</span>
                        @if ($phrase['fr'])
                            <span class="board-fr">{{ $phrase['fr'] }}</span>
                        @elseif (! empty($phrase['use']))
                            <span class="board-fr">{{ $phrase['use'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($board['vocabulary'] !== [])
            <h3 class="board-heading">{{ __('Vocabulaire') }}</h3>
            <ul class="board-words">
                @foreach ($board['vocabulary'] as $i => $word)
                    <li class="board-item board-word" data-board-item="w{{ $i }}" data-kind="word" data-say="{{ $word['en'] }}">
                        <span class="board-en" lang="{{ $boardLang }}">{{ $word['en'] }}</span>
                        @if ($word['fr'])
                            <span class="board-fr">{{ $word['fr'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($board['verbs'] !== [])
            <h3 class="board-heading">{{ __('Verbes') }}</h3>
            <ul class="board-list">
                @foreach ($board['verbs'] as $i => $verb)
                    <li class="board-item" data-board-item="b{{ $i }}" data-kind="verb" data-say="{{ $verb['forms'] }}">
                        <span class="board-en" lang="{{ $boardLang }}">{{ $verb['forms'] }}</span>
                        @if ($verb['fr'])
                            <span class="board-fr">{{ $verb['fr'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($board['rule']['en'] || $board['rule']['fr'])
            <h3 class="board-heading">{{ __('La règle') }}</h3>
            <p class="board-item board-rule" @if ($board['rule']['en']) data-board-item="r" data-kind="phrase" data-say="{{ $board['rule']['en'] }}" @endif>
                @if ($board['rule']['en'])
                    <span class="board-en" lang="{{ $boardLang }}">{{ $board['rule']['en'] }}</span>
                @endif
                @if ($board['rule']['fr'])
                    <span class="board-fr">{{ $board['rule']['fr'] }}</span>
                @endif
            </p>
        @endif

        {{-- Piège du jour des francophones (programme officiel) : expliqué par contraste, sans surlignage. --}}
        @if (! empty($board['pitfall']))
            <h3 class="board-heading"><x-icon name="alert" /> {{ __('Attention, piège') }}</h3>
            <p class="board-pitfall">{{ $board['pitfall'] }}</p>
        @endif
    </div>
</details>
