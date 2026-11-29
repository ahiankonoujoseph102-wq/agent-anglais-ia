@php
    use App\Enums\Language;
    use App\Support\Languages;

    // « Apprendre aussi l'allemand » : seulement quand l'allemand est proposé à cet élève (Languages::offeredTo).
    $user = auth()->user();
    $german = Language::German;
    $show = $user !== null && Languages::offeredTo($user, $german);
    $done = $show && $user->assessmentIn($german)->exists();
@endphp

@if ($show)
    <section {{ $attributes->merge(['class' => 'card']) }} aria-labelledby="langue-allemand">
        <h2 id="langue-allemand"><x-icon name="messages" /> Apprenez aussi l'allemand</h2>
        <p>Les mêmes professeurs, la même méthode : une évaluation orale gratuite pour trouver votre niveau d'allemand.</p>
        @unless (Languages::isReady($german))
            <p class="muted small">Visible seulement par l'équipe et les comptes de test, en attendant l'ouverture.</p>
        @endunless
        <a class="btn btn-outline" href="{{ route('assessment.show', ['langue' => $german->slug()]) }}">
            {{ $done ? 'Voir mon résultat en allemand' : 'Passer mon évaluation gratuite d\'allemand' }}
        </a>
    </section>
@endif
