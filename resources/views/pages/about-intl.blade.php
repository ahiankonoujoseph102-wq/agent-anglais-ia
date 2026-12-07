{{--
    « À propos » pour un site en anglais ou en allemand (PageController::about) : les mêmes faits vérifiés que la page
    française (fondateur, partenaire, fonctionnement du professeur), sans le texte écrit pour les francophones qui
    apprennent l'anglais. Aucune mention de l'intelligence artificielle sur une page publique.
--}}
@php
    use App\Support\Asset;
    use App\Support\Founder;
    use App\Support\Navigation;
    use App\Support\Seo;

    $teacher = config('avatar.model.name');
    $platform = config('platform.name');
    $founder = config('platform.founder');
    $minutes = config('platform.assessment.max_minutes');
    $keepDays = (int) config('platform.transcripts.keep_days');
@endphp

<x-layout :title="__('À propos de :platform', ['platform' => $platform])"
          :description="__(':platform : apprendre à parler une langue depuis son téléphone, avec :teacher. Qui est derrière la plateforme et comment fonctionne le professeur.', ['platform' => $platform, 'teacher' => $teacher])">
    <div class="auth-head rise">
        <span class="icon-bubble icon-bubble-primary"><x-icon name="info" /></span>
        <h1>{{ __('À propos de :platform', ['platform' => $platform]) }}</h1>
        <p>{{ __('Apprendre à parler une langue depuis son téléphone, avec un professeur disponible chaque jour.') }}</p>
        @if (\App\Support\Partner::active() && filled(config('platform.brand.meaning')))
            {{-- Sens du nom choisi par la partenaire (config/platform.php → partner.brand). --}}
            <p class="muted">{{ __((string) config('platform.brand.meaning')) }} <strong>{{ __((string) config('platform.brand.tagline')) }}</strong></p>
        @endif
    </div>
    <x-top-cta />

    <x-partner-card :heading="__('Votre interlocutrice pour :platform', ['platform' => $platform])" />

    <section class="section" aria-labelledby="apropos-fondateur" id="fondateur">
        <div class="card about-card reveal">
            @if (Founder::photoUrl())
                <img class="founder-photo" src="{{ Founder::photoUrl() }}" width="320" height="320" alt="{{ $founder['name'] }}" loading="lazy" decoding="async">
            @endif
            <div>
                <h2 id="apropos-fondateur">{{ $founder['name'] }}, {{ __(':role de :platform', ['role' => __(mb_strtolower((string) $founder['role'])), 'platform' => Founder::platform()]) }}</h2>
                @if (\App\Support\Partner::active())
                    <p>{{ __(':origin a été fondé par :name, à Lomé, au Togo. Il a conçu et programmé :teacher et le site ; :platform est une édition partenaire de :origin.', ['origin' => Founder::platform(), 'platform' => $platform, 'name' => $founder['name'], 'teacher' => $teacher]) }}</p>
                @else
                    <p>{{ __(':platform a été fondé par :name, à Lomé, au Togo. Il a aussi conçu et développé le site et :teacher.', ['platform' => $platform, 'name' => $founder['name'], 'teacher' => $teacher]) }}</p>
                @endif
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="apropos-teacher">
        <div class="students students-reverse reveal">
            <figure class="photo-frame"><img src="{{ Asset::url('images/teacher-joe.webp') }}" width="560" height="560" alt="{{ $teacher }}" loading="lazy" decoding="async"></figure>
            <div>
                <span class="eyebrow">{{ __('Votre professeur') }}</span>
                <h2 id="apropos-teacher">{{ __('Comment fonctionne :teacher', ['teacher' => $teacher]) }}</h2>
                <ul class="check-list">
                    <li><x-icon name="sparkle" /> {{ __(':teacher est un personnage animé en 3D dans votre navigateur ; sa bouche suit sa voix.', ['teacher' => $teacher]) }}</li>
                    <li><x-icon name="bubble" /> {{ __(':teacher a été conçu et programmé par :name, selon la méthode pédagogique de :platform.', ['teacher' => $teacher, 'name' => $founder['name'], 'platform' => Founder::platform()]) }}</li>
                    <li><x-icon name="globe" /> {{ __("Il enseigne l'anglais, l'allemand et le français ; toutes les explications sont dans votre langue.") }}</li>
                    <li><x-icon name="level" /> {{ __("L'évaluation orale gratuite donne votre niveau, de A1 à C2, en :minutes minutes, puis :teacher vous montre comment se passe une leçon et répond à vos questions.", ['minutes' => $minutes, 'teacher' => $teacher]) }}</li>
                    <li><x-icon name="check-circle" /> <span>{{ __('Chaque séance se passe en quatre temps : la leçon au tableau, la pratique guidée, une conversation dans une situation de votre vie, puis le bilan ; vos erreurs sont gardées pour les revoir.') }}</span></li>
                    <li><x-icon name="clock" /> {{ __("Il annonce la durée, vous prévient avant la fin, et le site arrête la séance à l'heure.") }}</li>
                    <li><x-icon name="shield" /> <span>{{ __("Votre voix n'est jamais enregistrée ; le texte des conversations est effacé après :days jours.", ['days' => $keepDays]) }} <a href="{{ route('privacy') }}">{{ __('Confidentialité') }}</a></span></li>
                </ul>
                <a class="btn btn-accent btn-lg" href="{{ Navigation::assessmentUrl() }}"><x-icon name="mic" /> {{ __('Passer mon évaluation gratuite') }}</a>
                <p class="muted small next-step"><a href="{{ route('plans') }}">{{ __('Voir les formules et les prix') }}</a></p>
            </div>
        </div>
    </section>

    @push('head')
        {!! Seo::jsonLd(Seo::founder()) !!}
    @endpush
</x-layout>
