{{--
    Action principale en haut d'une page publique longue (« À propos », « Comment ça marche », guides) : le bouton
    orange de l'évaluation gratuite reste visible sans défiler à 360 × 640. Durée lue dans la configuration, niveaux
    lus dans App\Enums\Level. Le même appel peut revenir en bas de la page (<x-guide-cta>).
--}}
@php
    $levels = \App\Enums\Level::cases();
@endphp
<div {{ $attributes->class(['top-cta rise']) }}>
    <a class="btn btn-accent btn-lg" href="{{ \App\Support\Navigation::assessmentUrl() }}"><x-icon name="mic" /> {{ __('Passer mon évaluation gratuite') }}</a>
    {{-- Visiteur d'un site qui enseigne plusieurs langues (MUTOVOX) : « votre niveau », sans nommer une langue. --}}
    @if (! auth()->check() && \App\Support\Partner::active())
        <p class="muted small">{{ __('Évaluation orale gratuite de :minutes minutes : votre niveau, de :first à :last.', ['minutes' => config('platform.assessment.max_minutes'), 'first' => $levels[0]->value, 'last' => end($levels)->value]) }}</p>
    @else
        <p class="muted small">{{ __("Évaluation orale gratuite de :minutes minutes : votre niveau d':language, de :first à :last.", ['minutes' => config('platform.assessment.max_minutes'), 'language' => \App\Support\Languages\Languages::learning(), 'first' => $levels[0]->value, 'last' => end($levels)->value]) }}</p>
    @endif
</div>
