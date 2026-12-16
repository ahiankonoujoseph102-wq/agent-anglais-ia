{{--
    Accueil pour un site en anglais ou en allemand (HomeController, langue ≠ français) : la page française reste la
    page d'origine, écrite pour le référencement des francophones. Ici : les langues qu'on peut apprendre depuis cette
    langue (config/languages.php → pairs), mêmes faits vérifiés (évaluation gratuite, niveaux, formules, paiement),
    textes dans lang/*.json. Un seul bouton orange au premier écran, aux formules et à l'appel final.
--}}
@php
    use App\Enums\Level;
    use App\Support\Asset;
    use App\Support\Languages\Languages;
    use App\Support\Teachers\Teachers;

    $locale = app()->getLocale();
    $minutes = config('platform.assessment.max_minutes');
    $teacher = config('avatar.model.name');
    $platform = config('platform.name');
    $targets = array_map(fn ($code) => Languages::name($code), (array) config("languages.pairs.{$locale}", []));
    $languages = implode(' '.__('ou').' ', $targets);
    $start = auth()->check() ? (auth()->user()->assessment()->exists() ? route('dashboard') : route('assessment.show')) : route('register');
    $startLabel = auth()->check() && auth()->user()->assessment()->exists() ? __('Aller à mon espace') : __('Passer mon évaluation gratuite');
    $levels = Level::cases();
@endphp

<x-layout install :title="__('Parlez :languages avec :teacher, chaque jour', ['languages' => $languages, 'teacher' => $teacher])"
          :description="__('Apprenez :languages à l\'oral sur votre téléphone avec :teacher, de A1 à C2. Évaluation orale gratuite de :minutes minutes.', ['languages' => $languages, 'teacher' => $teacher, 'minutes' => $minutes])">
    <section class="hero" aria-labelledby="promesse">
        <span class="hero-blob" aria-hidden="true"></span>
        <div class="hero-text rise">
            <span class="eyebrow hero-eyebrow"><x-icon name="mic" /> {{ \App\Support\Partner::active() ? __((string) config('platform.brand.tagline')) : __('Osez parler, à votre rythme') }}</span>
            <h1 id="promesse">{!! __('Parlez :languages avec :teacher, chaque jour', ['languages' => e($languages), 'teacher' => '<span class="accent">'.e($teacher).'</span>']) !!}</h1>
            <p class="lead">{{ __(':teacher vous fait parler sans gêne ni jugement, depuis votre téléphone.', ['teacher' => $teacher]) }}</p>
            <a class="btn btn-accent btn-lg btn-block hero-cta" href="{{ $start }}"><x-icon name="mic" /> {{ $startLabel }}</a>
            <p class="hero-reassure"><x-icon name="check-circle" /> <span>{{ __('Évaluation orale gratuite de :minutes minutes : votre niveau, de :first à :last.', ['minutes' => $minutes, 'first' => $levels[0]->value, 'last' => $levels[count($levels) - 1]->value]) }}</span></p>
            @guest
                <a class="btn btn-outline btn-block hero-login" href="{{ route('login') }}">{{ __("J'ai déjà un compte") }}</a>
            @endguest
            <x-how-video :video="$howVideo ?? null" />
            <div class="hero-more">
                <p>{{ __('Vous choisissez la langue que vous apprenez en créant votre compte. Toutes les explications sont dans votre langue.') }}</p>
                @if (Teachers::hasChoice())
                    <p class="hero-also">{{ __('Choisissez votre professeur :', []) }} <a href="#professeurs">{{ Teachers::names() }}</a>.</p>
                @endif
            </div>
        </div>
        <figure class="hero-media rise" style="--i: 2">
            <img src="{{ Asset::url(config('platform.brand.portrait')) }}" width="560" height="560" alt="{{ $teacher }}" fetchpriority="high">
            {{-- Vidéo de présentation prête : bouton de lecture sur l'image (visible dès le premier écran du téléphone). --}}
            @if ($howVideo ?? null)
                <a class="hero-play" href="{{ route('how') }}#{{ $howVideo->key }}" data-how-play data-src="{{ route('how.video', $howVideo->key) }}" data-poster="{{ route('how.poster', $howVideo->key) }}" aria-haspopup="dialog">
                    <span class="how-play-icon" aria-hidden="true"><x-icon name="play" /></span>
                    <span>{{ __('Voir comment ça marche') }}</span>
                </a>
            @endif
            {{-- Autre professeur proposé : pastille dans le coin de l'image, vers la section des professeurs (comme l'accueil français). --}}
            @foreach (array_filter(Teachers::choosable(), fn ($other) => ! $other->isDefault()) as $other)
                @if ($loop->first)
                    <a class="hero-alt" href="#professeurs">
                        <span class="hero-alt-face"><img src="{{ Asset::url($other->portrait()) }}" width="96" height="96" alt="" loading="lazy" decoding="async"></span>
                        <span class="hero-alt-text">{!! __('ou :name,<br>au choix', ['name' => e($other->name())]) !!}</span>
                    </a>
                @endif
            @endforeach
        </figure>
    </section>

    <section class="section band band-soft" aria-labelledby="langues">
        <div class="section-head reveal">
            <span class="eyebrow">{{ __('Langues') }}</span>
            <h2 id="langues">{{ __('Ce que vous pouvez apprendre') }}</h2>
        </div>
        <ul class="course-plus course-plus-light reveal">
            @foreach ((array) config("languages.pairs.{$locale}", []) as $code)
                <li><x-icon name="globe" /> <span><strong>{{ ucfirst(Languages::name($code)) }}</strong> · {{ __(':levels : un programme de 12 unités par niveau, des premiers mots aux discussions avancées.', ['levels' => $levels[0]->value.'–'.$levels[count($levels) - 1]->value]) }}</span></li>
            @endforeach
        </ul>
    </section>

    {{-- Les deux professeurs (rien avec un seul professeur proposé). --}}
    <x-teacher-lineup />

    <section class="section band" aria-labelledby="etapes">
        <div class="section-head reveal">
            <span class="eyebrow">{{ __('Comment ça marche') }}</span>
            <h2 id="etapes">{{ __('Quatre étapes simples') }}</h2>
        </div>
        <ol class="how">
            <li class="card reveal reveal-side" style="--i: 0">
                <div class="how-head"><span class="how-num">1</span><span class="icon-bubble"><x-icon name="user-plus" /></span></div>
                <h3>{{ __('Créez votre compte') }}</h3>
                <p>{{ __('Avec votre nom, votre numéro de téléphone et la langue que vous voulez apprendre.') }}</p>
            </li>
            <li class="card reveal reveal-side" style="--i: 1">
                <div class="how-head"><span class="how-num">2</span><span class="icon-bubble"><x-icon name="mic" /></span></div>
                <h3>{{ __("Passez l'évaluation gratuite") }}</h3>
                <p>{{ __(":minutes minutes à l'oral pour trouver votre niveau, puis une mini-leçon sur vos propres erreurs et vos questions.", ['minutes' => $minutes]) }}</p>
            </li>
            <li class="card reveal reveal-side" style="--i: 2">
                <div class="how-head"><span class="how-num">3</span><span class="icon-bubble"><x-icon name="wallet" /></span></div>
                <h3>{{ __('Choisissez votre formule') }}</h3>
                <p>{{ __('À la semaine ou au mois. Paiement par Mobile Money au Togo, au Burkina Faso, au Bénin et en Côte d\'Ivoire ; depuis un autre pays, écrivez-nous sur WhatsApp.') }}</p>
            </li>
            <li class="card reveal reveal-side" style="--i: 3">
                <div class="how-head"><span class="how-num">4</span><span class="icon-bubble"><x-icon name="calendar-check" /></span></div>
                <h3>{{ __('Parlez chaque jour') }}</h3>
                <p>{{ __('Quatre petites questions, et votre programme personnel est prêt : première séance possible le jour même.') }}</p>
            </li>
        </ol>
    </section>

    <section class="section band band-dark" aria-labelledby="cours">
        <div class="section-head reveal">
            <span class="eyebrow">{{ __('Une séance avec :teacher', ['teacher' => $teacher]) }}</span>
            <h2 id="cours">{{ __('Comment se passe votre cours avec :teacher ?', ['teacher' => $teacher]) }}</h2>
            <p class="muted">{{ __('Patient, sans jugement, à votre rythme : vous pouvez lui poser une question à tout moment, même dans votre langue.') }}</p>
        </div>
        <ol class="card course-steps reveal">
            <li><span class="how-num course-num">1</span><p><strong>{{ __('La leçon :') }}</strong> {{ __('les phrases, les mots et la règle du jour, au tableau, simplement ; expliqués dans votre langue si vous ne comprenez pas.') }}</p></li>
            <li><span class="how-num course-num">2</span><p><strong>{{ __('La pratique :') }}</strong> {{ __('vous répétez et vous construisez vos phrases, guidé par :teacher.', ['teacher' => $teacher]) }}</p></li>
            <li><span class="how-num course-num">3</span><p><strong>{{ __('La conversation :') }}</strong> {{ __('vous utilisez la leçon dans une vraie situation de votre vie ; vos erreurs sont corrigées avec douceur.') }}</p></li>
            <li><span class="how-num course-num">4</span><p><strong>{{ __('Le bilan :') }}</strong> {{ __('ce que vous avez appris, et une phrase à retenir.') }}</p></li>
        </ol>
        <ul class="levels reveal" aria-label="{{ __('Les niveaux, de A1 à C2') }}">
            @foreach ($levels as $level)
                <li><strong class="level-dot">{{ $level->value }}</strong><span>{{ $level->label() }}</span></li>
            @endforeach
        </ul>
        <p class="muted small reveal next-step">{{ __('Un programme construit pour vous, vos erreurs revues aux séances suivantes, un bilan oral et une attestation à la fin de chaque niveau.') }}</p>
    </section>

    <section class="section band" aria-labelledby="plans">
        <div class="section-head reveal">
            <span class="eyebrow">{{ __('Formules') }}</span>
            <h2 id="plans">{{ __('Des formules à la semaine ou au mois') }}</h2>
            <p class="muted">{{ __("L'évaluation est offerte. Ensuite, choisissez la durée de séance qui vous convient.") }}</p>
        </div>
        <div class="plans">
            @foreach ($plans as $plan)
                <x-plan-card compact :plan="$plan" :href="auth()->check() ? route('payment.create', $plan->key) : route('register')" class="reveal" style="--i: {{ $loop->index }}" />
            @endforeach
        </div>
    </section>

    <x-partner-card />

    <section class="section band">
        <div class="cta-band reveal">
            <h2>{{ __('Votre première conversation commence aujourd\'hui') }}</h2>
            <p>{{ __('Une évaluation orale gratuite avec :teacher : votre niveau, une mini-leçon sur vos propres erreurs et vos questions.', ['teacher' => $teacher]) }}</p>
            <div class="cta-actions">
                <a class="btn btn-accent btn-lg" href="{{ $start }}"><x-icon name="mic" /> {{ $startLabel }}</a>
                @if ($whatsappUrl)
                    <a class="btn btn-whatsapp btn-lg" href="{{ $whatsappUrl }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> {{ __('Une question ? WhatsApp') }}</a>
                @endif
            </div>
        </div>
    </section>
</x-layout>
