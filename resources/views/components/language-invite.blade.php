@php
    use App\Enums\Language;
    use App\Support\Languages;

    // « Apprendre aussi l'allemand » : seulement quand l'allemand est proposé à cet élève (Languages::offeredTo) et
    // qu'il étudie l'anglais (sinon, <x-study-language> en haut de « Mon espace »).
    $user = auth()->user();
    $german = Language::German;
    $show = $user !== null && Languages::offeredTo($user, $german) && $user->studyLanguage() === Language::English;
    $assessment = $show ? $user->assessmentIn($german)->first() : null;
@endphp

@if ($show)
    <section {{ $attributes->merge(['class' => 'card']) }} aria-labelledby="langue-allemand">
        <h2 id="langue-allemand"><x-icon name="messages" /> Apprenez aussi l'allemand</h2>
        <p>Les mêmes professeurs, la même méthode : une évaluation orale gratuite pour trouver votre niveau d'allemand, puis une formule d'allemand à part de l'anglais.</p>
        @unless (Languages::isReady($german))
            <p class="muted small">Visible seulement par l'équipe et les comptes de test, en attendant l'ouverture.</p>
        @endunless
        @if ($assessment?->level)
            <form method="POST" action="{{ route('language.choose') }}">
                @csrf
                <input type="hidden" name="langue" value="{{ $german->slug() }}">
                <button type="submit" class="btn btn-outline">Apprendre l'allemand</button>
            </form>
            <a href="{{ route('assessment.show', ['langue' => $german->slug()]) }}">Voir mon résultat en allemand</a>
        @else
            <a class="btn btn-outline" href="{{ route('assessment.show', ['langue' => $german->slug()]) }}">
                {{ $assessment ? 'Voir mon résultat en allemand' : 'Passer mon évaluation gratuite d\'allemand' }}
            </a>
        @endif
    </section>
@endif
