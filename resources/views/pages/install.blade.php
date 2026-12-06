{{--
    Installer l'application : la fenêtre du navigateur quand il la propose (bouton, public/js/app.js), sinon les
    explications pas à pas pour Android et pour iPhone. Page utile aussi sans JavaScript. Pas dans le référencement.
--}}
@php
    $platform = config('platform.name');
    $teacher = config('avatar.model.name');
@endphp

<x-layout :title="__('Installer l\'application')" :description="__('Installez l\'application :platform sur votre téléphone Android ou iPhone pour retrouver :teacher et vos cours d\':language en un geste.', ['platform' => $platform, 'teacher' => $teacher, 'language' => \App\Support\Languages\Languages::learning()])" narrow>
    <div class="auth-head rise">
        <span class="icon-bubble icon-bubble-primary"><x-icon name="download" /></span>
        <h1>{{ __("Installer l'application") }}</h1>
        <p>{{ __("Installez :platform pour retrouver :teacher en un geste, depuis l'écran d'accueil de votre téléphone, comme une application.", ['platform' => $platform, 'teacher' => $teacher]) }}</p>
    </div>

    {{-- Application déjà installée (ouverte depuis l'écran d'accueil) : rien à faire. --}}
    <div class="alert alert-success install-done" role="status">
        <x-icon name="check-circle" />
        <div>{{ __(":platform est déjà installée sur ce téléphone : vous l'avez ouverte depuis votre écran d'accueil.", ['platform' => $platform]) }}</div>
    </div>

    {{-- Juste installée (événement « appinstalled », public/js/app.js) : où la trouver. --}}
    <div class="alert alert-success install-success" role="status">
        <x-icon name="check-circle" />
        <div>{{ __(':platform est installée : vous la trouverez parmi les applications de votre téléphone, avec son icône.', ['platform' => $platform]) }}</div>
    </div>

    <section class="card rise install-steps" style="--i: 1" aria-labelledby="install-android" data-install-link-item>
        <h2 id="install-android">{{ __('Sur Android (Chrome, Samsung Internet)') }}</h2>
        {{-- Affiché seulement quand le navigateur propose l'installation (public/js/app.js) : il ouvre sa fenêtre. --}}
        <button type="button" class="btn btn-accent btn-block btn-lg" data-install-button data-install-now hidden><x-icon name="download" /> {{ __('Installer maintenant') }}</button>
        {{-- En attendant la proposition du navigateur (avec JavaScript seulement). --}}
        <p class="install-wait muted" data-install-wait role="status">
            <span class="install-wait-soon">{{ __('Touchez la page et patientez quelques secondes : le bouton « Installer maintenant » va apparaître.') }}</span>
            <span class="install-wait-late">{{ __("Votre navigateur ne propose pas l'installation directe : suivez les étapes ci-dessous.") }}</span>
        </p>
        <p class="muted">{{ __('Ou par le menu du navigateur :') }}</p>
        <ol class="install-list">
            <li>{{ __('Touchez le menu du navigateur') }} <strong>⋮</strong>{{ __(', en haut à droite.') }}</li>
            <li>{{ __("Touchez « Installer l'application ». Si vous voyez seulement « Ajouter à l'écran d'accueil », touchez-le, puis choisissez « Installer », jamais « Créer un raccourci ».") }}</li>
            <li>{{ __('Confirmez avec « Installer » : après quelques secondes, :platform apparaît parmi les applications de votre téléphone.', ['platform' => $platform]) }}</li>
        </ol>
        <h3 class="install-sub">{{ __('Vous avez déjà une icône :platform avec le petit logo de Chrome ?', ['platform' => $platform]) }}</h3>
        <p class="muted">{{ __("C'est un simple raccourci vers le site, pas l'application. Retirez-le d'abord :") }}</p>
        <ol class="install-list">
            <li>{{ __("Appuyez longuement sur l'icône, puis touchez « Supprimer » (ou faites-la glisser vers « Supprimer »).") }}</li>
            <li>{{ __('Revenez sur cette page et touchez « Installer maintenant ».') }}</li>
        </ol>
    </section>

    <section class="card rise install-steps" style="--i: 2" aria-labelledby="install-iphone" data-install-link-item>
        <h2 id="install-iphone">{{ __('Sur iPhone et iPad (Safari)') }}</h2>
        <ol class="install-list">
            <li>{{ __('Touchez « Partager »') }} <x-icon name="share" :label="__('Partager')" />{{ __(", en bas de l'écran.") }}</li>
            <li>{{ __("Touchez « Sur l'écran d'accueil ».") }}</li>
            <li>{{ __("Touchez « Ajouter » : l'icône de :platform apparaît sur votre écran d'accueil.", ['platform' => $platform]) }}</li>
        </ol>
    </section>

    <p class="muted small next-step">{{ __("L'application ne prend presque pas de place : c'est le même site, ouvert en plein écran, sans barre d'adresse, avec son icône parmi vos applications. Vos séances, votre programme et vos cours restent les mêmes.") }}</p>
</x-layout>
