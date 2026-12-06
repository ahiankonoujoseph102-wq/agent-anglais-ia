{{--
    « Avis des élèves » (publique, ReviewController::index) : vrais avis, positifs comme négatifs, publiés tels qu'ils
    ont été écrits (App\Support\Reviews\Reviews). Aucun avis inventé, aucune note moyenne avant platform.reviews.average_min
    avis, et AUCUNE donnée structurée de note (Google n'accepte pas les étoiles d'un site sur lui-même).
--}}
@php
    $platform = config('platform.name');
    $teacher = config('avatar.model.name');
@endphp

@php($fr = app()->getLocale() === 'fr')
<x-layout :title="$fr ? 'Avis des élèves sur les cours d\'anglais' : __('Avis des élèves')"
          :description="$fr ? 'Les avis des élèves de '.$platform.' sur leurs séances d\'anglais avec '.$teacher.', publiés tels qu\'ils ont été écrits, positifs comme négatifs.' : __('Les avis des élèves de :platform sur leurs séances avec :teacher, publiés tels qu\'ils ont été écrits, positifs comme négatifs.', ['platform' => $platform, 'teacher' => $teacher])">
    <div class="auth-head rise">
        <span class="icon-bubble icon-bubble-primary"><x-icon name="star" /></span>
        <h1>{{ __('Avis des élèves') }}</h1>
        <p>{{ __('Ce que pensent nos élèves de leurs séances avec :teacher.', ['teacher' => $teacher]) }}</p>
    </div>

    @if ($stats['count'] > 0)
        <p class="review-stats">
            @if ($stats['average'] !== null)
                <x-stars :rating="(int) round($stats['average'])" />
                <strong>{{ __(':value sur 5', ['value' => app()->getLocale() === 'en' ? (string) $stats['average'] : str_replace('.', ',', (string) $stats['average'])]) }}</strong> ·
            @endif
            {{ $stats['count'] }} {{ $stats['count'] > 1 ? __('avis publiés') : __('avis publié') }}
        </p>
    @endif

    @if ($canReview)
        <p class="review-own">
            <a class="btn btn-outline" href="{{ route('reviews.edit') }}"><x-icon name="star" /> {{ $mine ? __('Modifier mon avis') : __('Donner mon avis') }}</a>
        </p>
    @endif

    <section class="reviews-list" aria-label="{{ __('Avis publiés') }}">
        @forelse ($reviews as $review)
            <x-review-card :review="$review" />
        @empty
            <div class="card empty-state">
                <span class="icon-bubble"><x-icon name="star" /></span>
                <p>{{ __('Aucun avis publié pour le moment. Vous avez passé votre évaluation ou suivi une séance ? Soyez le premier à donner le vôtre.') }}</p>
                <a class="btn btn-accent" href="{{ \App\Support\Navigation::assessmentUrl() }}"><x-icon name="mic" /> {{ __('Passer mon évaluation gratuite') }}</a>
            </div>
        @endforelse
    </section>

    {{ $reviews->links() }}

    <section class="card review-rules" aria-labelledby="regles-avis">
        <h2 id="regles-avis">{{ __('Comment nous publions les avis') }}</h2>
        <ul>
            <li>{{ __('Seuls des élèves inscrits peuvent laisser un avis : après leur évaluation gratuite, ou après une séance avec une formule.') }}</li>
            <li>{{ __("Les avis sont publiés tels qu'ils ont été écrits, positifs comme négatifs. Nous ne les modifions jamais.") }}</li>
            <li>{{ __('Notre équipe vérifie avant publication les avis très négatifs et ceux qui contiennent un lien, un numéro ou un mot grossier. Elle retire seulement les avis insultants, hors sujet ou qui contiennent des données personnelles.') }}</li>
            <li>{{ __('Pour le remercier du temps pris, chaque élève qui laisse un avis reçoit :minutes minutes de séance offertes, quelle que soit sa note.', ['minutes' => $bonusMinutes]) }}</li>
            <li>{{ __("Seuls le prénom, l'initiale du nom, le pays et le niveau sont affichés.") }}</li>
        </ul>
    </section>
</x-layout>
