{{-- Donner (ou modifier) son avis (ReviewController::edit) : note, texte court, accord pour la publication. --}}
@php
    $platform = config('platform.name');
    $max = (int) config('platform.reviews.max_characters');
    // Note déjà choisie en touchant une étoile de l'invitation (?note=1 à 5) : il ne reste qu'à écrire.
    $asked = (int) request()->query('note');
    $rating = (int) old('rating', $review?->rating ?? ($asked >= 1 && $asked <= 5 ? $asked : 0));
    $starters = array_map(fn ($starter) => __($starter), ['Ce que j\'aime : ', 'Ce qui m\'aide le plus : ', 'Ce que j\'ai appris : ', 'Ce qui pourrait être mieux : ']);
@endphp

<x-layout :title="__('Mon avis')" narrow>
    <div class="auth-head rise">
        <span class="icon-bubble icon-bubble-primary"><x-icon name="star" /></span>
        <h1>{{ $review ? __('Modifier mon avis') : __('Donner mon avis') }}</h1>
        <p>{{ __("Une minute suffit. Positif ou négatif, votre avis aide d'autres personnes à oser commencer, et nous aide à faire mieux.") }}</p>
        @if (! $bonusGiven)
            <p class="small"><x-icon name="gift" /> {{ __('Merci du temps pris :') }} <strong>{{ __(':minutes minutes de séance offertes', ['minutes' => $bonusMinutes]) }}</strong>{{ __(', automatiquement, quelle que soit votre note.') }}</p>
        @endif
    </div>

    <form method="POST" action="{{ route('reviews.save') }}" class="card review-form">
        @csrf
        @method('PUT')

        <fieldset class="star-picker">
            <legend><span class="review-step">1</span> {{ __('Touchez les étoiles pour donner votre note') }}</legend>
            <p class="small muted review-scale">{{ __('1 étoile : pas content · 5 étoiles : très content') }}</p>
            <div class="star-choices">
                @for ($i = 5; $i >= 1; $i--)
                    <input type="radio" name="rating" id="note-{{ $i }}" value="{{ $i }}" @checked($rating === $i) required>
                    <label for="note-{{ $i }}" title="{{ __(':value sur 5', ['value' => $i]) }}"><x-icon name="star" /><span class="sr-only">{{ __(':value sur 5', ['value' => $i]) }}</span></label>
                @endfor
            </div>
            {{-- Note choisie, dite en clair (CSS :has, sans JavaScript). --}}
            <p class="star-chosen" aria-hidden="true">
                <span data-for="0">{{ __('Aucune note choisie pour le moment.') }}</span>
                @foreach ([1 => 'pas content', 2 => 'peu content', 3 => 'moyen', 4 => 'content', 5 => 'très content'] as $value => $word)
                    <span data-for="{{ $value }}">{{ __('Votre note : :value sur 5 (:word)', ['value' => $value, 'word' => __($word)]) }}</span>
                @endforeach
            </p>
            @error('rating')<p class="error">{{ $message }}</p>@enderror
        </fieldset>

        <label for="body"><span class="review-step">2</span> {{ __('Écrivez votre avis en quelques mots') }}</label>
        {{-- Débuts de phrase à toucher (public/js/app.js, data-insert) : l'élève écrit la suite lui-même. --}}
        <div class="review-starters" aria-label="{{ __('Idées pour commencer') }}">
            @foreach ($starters as $starter)
                <button type="button" class="chip" data-insert="{{ $starter }}" data-insert-target="body">{{ rtrim($starter, ' :') }}</button>
            @endforeach
        </div>
        <textarea id="body" name="body" rows="6" maxlength="{{ $max }}" required @if ($asked && ! old('body') && ! $review) autofocus @endif @class(['is-invalid' => $errors->has('body')]) aria-describedby="body-hint" placeholder="{{ __("Qu'avez-vous pensé de vos séances ? Qu'est-ce qui vous aide ? Qu'est-ce qui pourrait être mieux ?") }}">{{ old('body', $review?->body) }}</textarea>
        <p class="hint small" id="body-hint">{{ __('De :min à :max caractères. Pas de numéro de téléphone ni de lien.', ['min' => config('platform.reviews.min_characters'), 'max' => $max]) }}</p>
        @error('body')<p class="error">{{ $message }}</p>@enderror

        <p class="review-step-line"><span class="review-step">3</span> {{ __('Cochez la case, puis touchez le bouton orange') }}</p>
        <label class="checkbox option">
            <input type="checkbox" name="consent" value="1" @checked(old('consent', $review !== null)) required>
            <span>{{ __("J'accepte que mon avis soit publié sur :platform avec mon prénom, l'initiale de mon nom, mon pays et mon niveau.", ['platform' => $platform]) }}</span>
        </label>
        @error('consent')<p class="error">{{ $message }}</p>@enderror

        <button type="submit" class="btn btn-accent btn-lg btn-block"><x-icon name="check" /> {{ $review ? __('Enregistrer mon avis') : __('Publier mon avis') }}</button>

        <p class="muted small">{{ __("Positif ou négatif, votre avis est publié tel quel. Une note très basse, ou un texte avec un lien, un numéro ou un mot grossier, est d'abord vérifié par notre équipe.") }} <a href="{{ route('reviews.index') }}">{{ __('Voir les avis des élèves') }}</a></p>
    </form>
</x-layout>
