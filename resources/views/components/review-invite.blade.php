{{--
    Invitation à donner son avis (« Mon espace », page de résultat de l'évaluation) : seulement pour un élève qui peut
    en laisser un et ne l'a pas encore fait (App\Support\Reviews\Reviews::shouldInvite). Minutes offertes pour TOUT avis,
    quelle que soit la note ; jamais une demande de bonne note.
--}}
@props(['user' => auth()->user()])
@if (\App\Support\Reviews\Reviews::shouldInvite($user))
    @php
        $minutes = intdiv(\App\Support\Reviews\TimeBonuses::seconds(), 60);
        $teacher = \App\Support\Teachers\Teachers::forUser($user)->name();
    @endphp
    <section {{ $attributes->merge(['class' => 'card review-invite']) }} id="donner-mon-avis" aria-labelledby="review-invite-title">
        <div class="card-title"><span class="icon-bubble icon-bubble-accent"><x-icon name="star" /></span><h2 id="review-invite-title">{{ __('Votre avis compte') }}</h2></div>
        <p>{{ __("Comment se passe votre apprentissage avec :teacher ? Donnez votre avis en une minute, qu'il soit positif ou non : il aide d'autres personnes à oser commencer, et nous aide à faire mieux.", ['teacher' => $teacher]) }}</p>
        @if ($minutes > 0)
            <p class="small"><x-icon name="gift" /> {{ __('Merci du temps pris :') }} <strong>{{ __(':minutes minutes de séance offertes', ['minutes' => $minutes]) }}</strong>{{ $user->activeSubscription === null ? __(', quelle que soit votre note, ajoutées à votre première séance avec une formule.') : __(', quelle que soit votre note.') }}</p>
        @endif
        {{-- Une étoile touchée ouvre le formulaire avec cette note déjà choisie : il ne reste qu'à écrire quelques mots. --}}
        <p class="small review-invite-ask"><strong>1.</strong> {{ __('Touchez une étoile pour noter (1 étoile : pas content, 5 étoiles : très content).') }} <strong>2.</strong> {{ __('Écrivez quelques mots, puis publiez.') }}</p>
        <div class="review-invite-stars" role="group" aria-label="{{ __('Votre note, de 1 à 5') }}">
            @for ($i = 1; $i <= 5; $i++)
                <a href="{{ route('reviews.edit', ['note' => $i]) }}" title="{{ __(':count sur 5', ['count' => $i]) }}"><x-icon name="star" /><span class="sr-only">{{ __(':count sur 5', ['count' => $i]) }}</span></a>
            @endfor
        </div>
        <a class="btn btn-outline btn-block" href="{{ route('reviews.edit') }}"><x-icon name="star" /> {{ __('Donner mon avis') }}</a>
        <p class="small review-invite-google">{{ __('Vous préférez Google ?') }} <a href="{{ route('reviews.google') }}" target="_blank" rel="noopener">{{ __('Laisser mon avis sur notre page Google') }}<span class="sr-only"> {{ __("(s'ouvre dans un nouvel onglet)") }}</span></a></p>
    </section>
@endif
