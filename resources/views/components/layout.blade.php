@props(['title' => null, 'description' => null, 'narrow' => false, 'install' => false, 'focus' => false, 'indexable' => null, 'share' => false, 'shareImage' => null, 'shareAlt' => null])

@php
    use App\Support\Asset;
    use App\Support\Seo;

    $user = auth()->user();
    $isAdminPage = request()->is('admin', 'admin/*');
    // Barre du bas (téléphone) : apprenant connecté, hors écran de conversation (focus).
    $tabbar = $user && ! $isAdminPage && ! $focus && ! $user->must_change_password;
    $tab = fn (string ...$patterns) => request()->routeIs(...$patterns) ? 'is-active' : null;
    // Proposition d'installer l'application (bandeau) : accueil, et toutes les pages de l'apprenant connecté, jamais
    // pendant une séance avec le professeur, sur la page de bienvenue ni dans l'administration (public/js/app.js
    // décide ensuite : calendrier de rappel, application déjà installée). Jamais sur la page de paiement : le bandeau,
    // fixé en bas de l'écran, cacherait le bouton « J'ai payé, j'envoie ma capture ».
    $installBar = $install || ($tabbar && ! request()->routeIs('welcome.*', 'install', 'payment.create'));
    // Référencement : seules les pages publiques (App\Support\Seo::INDEXABLE_ROUTES) sont indexées.
    $indexable ??= Seo::indexable();
    $pageTitle = $title ? __($title).' · '.config('platform.name') : config('platform.name').' · '.str_replace(':teacher', (string) config('avatar.model.name'), __((string) config('platform.brand.home_title')));
    $pageDescription = $description ? __($description) : __((string) config('platform.brand.tagline'));
    // Fond léger des pages publiques autres que l'accueil (refonte, point 5) : deux formes floues en CSS, aucune image.
    $publicPage = $indexable && ! request()->routeIs('home');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="{{ config('platform.brand.theme_color') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    @if (config('services.google.site_verification'))
        <meta name="google-site-verification" content="{{ config('services.google.site_verification') }}">
    @endif
    <meta name="description" content="{{ $pageDescription }}">
    @if ($indexable)
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ Seo::canonical() }}">
    @else
        <meta name="robots" content="noindex, nofollow">
    @endif
    {{-- Partage (WhatsApp, Facebook, X) : titre, description et image aux couleurs de la marque ; aussi sur une page
         non indexée qui se partage (share : vérification d'une attestation). Image propre à la page : shareImage. --}}
    @if ($indexable || $share)
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="{{ config('platform.name') }}">
        <meta property="og:locale" content="{{ ['fr' => 'fr_FR', 'en' => 'en_US', 'de' => 'de_DE'][app()->getLocale()] ?? 'fr_FR' }}">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ $pageDescription }}">
        <meta property="og:url" content="{{ Seo::canonical() }}">
        <meta property="og:image" content="{{ Seo::url($shareImage ?? Seo::shareImage()) }}">
        <meta property="og:image:type" content="image/jpeg">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="{{ $shareAlt ?? config('platform.name').' : '.__((string) config('platform.brand.tagline')) }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $pageTitle }}">
        <meta name="twitter:description" content="{{ $pageDescription }}">
        <meta name="twitter:image" content="{{ Seo::url($shareImage ?? Seo::shareImage()) }}">
    @endif
    <link rel="manifest" href="{{ route('manifest') }}">
    <x-site-icons />
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="{{ config('platform.brand.short_name') ?: config('platform.name') }}">
    <link rel="preload" href="{{ asset('fonts/sora-2.000-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ Asset::url('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ Asset::url('css/app.css') }}">
    @if (config('platform.brand.stylesheet'))
        <link rel="stylesheet" href="{{ Asset::url(config('platform.brand.stylesheet')) }}">
    @endif
    {{-- Dès le <head> : classe « js », application ouverte depuis l'écran d'accueil, et invitation d'installation de
         Chrome gardée AVANT le chargement de app.js (sinon elle peut être perdue, et « Installer » ne ferait plus que
         des explications : voir public/js/app.js). --}}
    <script>document.documentElement.classList.add('js');if(matchMedia('(display-mode: standalone)').matches||navigator.standalone===true)document.documentElement.classList.add('is-standalone');addEventListener('beforeinstallprompt',function(e){e.preventDefault();window.installPrompt=e;document.documentElement.classList.add('can-install');});</script>
    <script type="module" src="{{ Asset::url('js/app.js') }}" data-sw="{{ asset('sw.js') }}" data-install-reminder="{{ Asset::url('js/install-reminder.js') }}" data-installed-message="{{ __(':platform est installée : retrouvez :teacher sur votre écran d\'accueil.', ['platform' => config('platform.name'), 'teacher' => auth()->check() ? \App\Support\Teachers\Teachers::forUser(auth()->user())->name() : config('avatar.model.name')]) }}"></script>
    @if (app()->getLocale() !== 'fr' && is_file($jsStrings = lang_path('js/'.app()->getLocale().'.json')))
        <script type="application/json" id="i18n-strings">{!! file_get_contents($jsStrings) !!}</script>
    @endif
    @stack('head')
    {{-- Pages suivantes chargées d'avance (Chrome 121 et plus) : dès que le doigt touche un lien (ou au survol sur
         ordinateur), la page commence à se charger : la navigation paraît immédiate. Seulement des pages publiques SANS
         effet de bord (jamais « Mon espace », la bienvenue, une séance, un paiement, WhatsApp, l'administration), et
         jamais le choix de la langue (il changerait la langue sans toucher). --}}
    @unless ($focus || $isAdminPage)
        <script type="speculationrules">{"prefetch":[{"source":"document","eagerness":"moderate","where":{"and":[{"or":[{"href_matches":"/"},{"href_matches":"/formules"},{"href_matches":"/a-propos"},{"href_matches":"/comment-ca-marche"},{"href_matches":"/guides"},{"href_matches":"/guides/*"},{"href_matches":"/inscription"},{"href_matches":"/connexion"},{"href_matches":"/contact"},{"href_matches":"/confidentialite"},{"href_matches":"/avis"},{"href_matches":"/apprendre-anglais/*"},{"href_matches":"/installer-l-application"},{"href_matches":"/devenir-ambassadeur"},{"href_matches":"/aide-aux-cours-d-anglais"},{"href_matches":"/preparer-un-entretien-en-anglais"},{"href_matches":"/mot-de-passe-oublie"}]},{"not":{"selector_matches":".lang-switch a, [data-no-prefetch]"}}]}}]}</script>
    @endunless
    {{-- Données structurées de la page, après celles propres à la page (WebPage, ContactPage, AboutPage) et fil d'Ariane, sur les pages indexées. --}}
    @if ($indexable)
        {!! Seo::jsonLd(Seo::webPage($pageTitle, $pageDescription)) !!}
        {!! Seo::jsonLd(Seo::currentBreadcrumbs()) !!}
    @endif
</head>
<body @class(['has-tabbar' => $tabbar, 'admin' => $isAdminPage, 'is-admin-user' => $user?->isStaff(), 'is-ambassador-user' => $user?->isAmbassador(), 'page-public' => $publicPage]) data-icon-style="{{ \App\Support\IconStyle::current() }}">
    <a class="skip-link" href="#contenu">{{ __('Aller au contenu') }}</a>

    <header class="site-header">
        <div class="container">
            <x-logo />
            @if ($user)
                @php
                    // Liens du compte connecté : la même liste dans le menu (téléphone, tablette)
                    // et dans la navigation complète (ordinateur, 1200 pixels et plus).
                    $links = array_values(array_filter([
                        $user->isStaff() ? ['route' => 'admin.payments.pending', 'active' => 'admin.*', 'icon' => 'shield', 'label' => __('Administration'), 'badge' => $pendingPaymentsCount] : null,
                        ['route' => 'dashboard', 'active' => 'dashboard', 'icon' => 'home', 'label' => __('Mon espace')],
                        ['route' => 'program.show', 'active' => 'program.*', 'icon' => 'calendar', 'label' => __('Mon programme')],
                        ['route' => 'lessons.history', 'active' => 'lessons.history', 'icon' => 'list', 'label' => __('Mes séances')],
                        ['route' => 'courses.index', 'active' => 'courses.*', 'icon' => 'book', 'label' => __('Mes cours')],
                        $user->isAmbassador() ? ['route' => 'ambassador.show', 'active' => 'ambassador.*', 'icon' => 'award', 'label' => __('Espace ambassadeur')] : null,
                        ['route' => 'account.edit', 'active' => 'account.*', 'icon' => 'user', 'label' => __('Mon compte')],
                        // Avis : « Donner mon avis » pour un élève qui peut en laisser un, sinon la page publique des avis
                        // (l'équipe ne laisse jamais d'avis). Dans le menu seulement : la navigation d'ordinateur reste courte.
                        \App\Support\Reviews\Reviews::canReview($user)
                            ? ['route' => 'reviews.edit', 'active' => 'reviews.edit', 'icon' => 'star', 'label' => $user->review()->exists() ? __('Mon avis') : __('Donner mon avis'), 'menu_only' => true]
                            : ['route' => 'reviews.index', 'active' => 'reviews.index', 'icon' => 'star', 'label' => __('Avis des élèves'), 'menu_only' => true],
                        ['route' => 'contact', 'active' => 'contact', 'icon' => 'bubble', 'label' => __('Aide')],
                    ]));
                @endphp
                <nav class="nav nav-desktop" aria-label="{{ __('Navigation principale') }}">
                    @foreach (array_filter($links, fn ($link) => empty($link['menu_only'])) as $link)
                        <a href="{{ route($link['route']) }}" @class([$tab($link['active'])]) @if (request()->routeIs($link['active'])) aria-current="page" @endif>
                            <x-icon :name="$link['icon']" /> {{ $link['label'] }}
                            @if (($link['badge'] ?? 0) > 0)
                                <span class="badge badge-alert" title="{{ __('Paiements en attente') }}">{{ $link['badge'] }}</span>
                            @endif
                        </a>
                    @endforeach
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link"><x-icon name="logout" /> {{ __('Déconnexion') }}</button>
                    </form>
                </nav>

                {{-- Téléphone et tablette : un seul bouton « Menu » (<details> : fonctionne sans JavaScript, au clavier). --}}
                <details class="menu" data-menu>
                    <summary class="menu-button" aria-label="{{ __('Ouvrir le menu') }}">
                        <x-icon name="menu" /> <span>{{ __('Menu') }}</span>
                        @if ($user->isStaff() && $pendingPaymentsCount > 0)
                            <span class="badge badge-alert" title="{{ __('Paiements en attente') }}">{{ $pendingPaymentsCount }}</span>
                        @endif
                    </summary>
                    <nav class="menu-panel" aria-label="{{ __('Navigation principale') }}">
                        @foreach ($links as $link)
                            <a href="{{ route($link['route']) }}" @class([$tab($link['active'])]) @if (request()->routeIs($link['active'])) aria-current="page" @endif>
                                <x-icon :name="$link['icon']" /> <span>{{ $link['label'] }}</span>
                                @if (($link['badge'] ?? 0) > 0)
                                    <span class="badge badge-alert">{{ $link['badge'] }}</span>
                                @endif
                            </a>
                        @endforeach
                        <a href="{{ route('install') }}" data-install-link @if (request()->routeIs('install')) aria-current="page" @endif><x-icon name="download" /> <span>{{ __("Installer l'application") }}</span></a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"><x-icon name="logout" /> <span>{{ __('Déconnexion') }}</span></button>
                        </form>
                    </nav>
                </details>
            @else
                <nav class="nav" aria-label="{{ __('Navigation principale') }}">
                    <x-lang-switch compact />
                    <a href="{{ route('login') }}" @class([$tab('login')]) @if (request()->routeIs('login')) aria-current="page" @endif>{{ __('Connexion') }}</a>
                    <a class="nav-cta" href="{{ route('register') }}">{{ __('Inscription') }}</a>
                </nav>
            @endif
        </div>
    </header>

    {{-- « Voir son espace » de l'administration : toujours visible, avec la sortie. --}}
    @if (\App\Support\Admin\ViewAs::active())
        <div class="view-as-bar" role="status">
            <div class="container">
                <p><x-icon name="eye" /> <strong>Lecture seule</strong> : vous voyez l'espace de {{ \App\Support\Admin\ViewAs::learner()->name }}, tel qu'il le voit. Rien n'y est modifié.</p>
                <form method="POST" action="{{ route('admin.view-as.stop') }}">
                    @csrf
                    <button type="submit" class="btn btn-accent">Revenir à l'administration</button>
                </form>
            </div>
        </div>
    @endif

    <main id="contenu">
        <div class="container {{ $narrow ? 'container-narrow' : '' }}">
            @if (session('status'))
                {{-- Message de confirmation en haut de la page, qui disparaît tout seul (animation CSS,
                     même sans JavaScript) : plus long à lire, plus longtemps affiché. --}}
                <div class="toast" role="status" data-toast
                     style="--toast-delay: {{ min(10, 4 + intdiv(mb_strlen((string) session('status')), 25)) }}s">
                    <x-icon name="check-circle" />
                    <div>{{ session('status') }}</div>
                    <button type="button" class="toast-close" data-toast-close aria-label="{{ __('Fermer le message') }}" hidden><x-icon name="close" /></button>
                </div>
            @endif

            @if (isset($errors) && $errors->any())
                {{-- Formulaire renvoyé avec des erreurs : le premier point à corriger, en haut de l'écran ;
                     le focus va sur le premier champ en erreur (autofocus de <x-input>, public/js/app.js). --}}
                <div class="toast toast-error" role="alert" data-toast style="--toast-delay: 10s">
                    <x-icon name="alert" />
                    <div>
                        @if ($errors->count() > 1)
                            {{ __(':count points à corriger :', ['count' => $errors->count()]) }}
                        @else
                            {{ __('À corriger :') }}
                        @endif
                        {{ $errors->first() }}
                    </div>
                    <button type="button" class="toast-close" data-toast-close aria-label="{{ __('Fermer le message') }}" hidden><x-icon name="close" /></button>
                </div>
            @endif

            @php
                // Repères des pages publiques (refonte, point 4) : « Vous êtes ici » en haut, retour en haut en bas. Pas
                // sur l'inscription (formulaire court, bouton visible sans défiler) ni sur Contact (page courte).
                $routeName = request()->route()?->getName();
                $crumb = in_array($routeName, ['register', 'contact', 'login', 'password.forgot'], true) ? null : Seo::currentCrumb();
                $backToTop = $crumb !== null || $routeName === 'guides.show';
            @endphp
            @if ($crumb !== null)
                <nav class="breadcrumb page-crumb small" aria-label="{{ __("Fil d'Ariane") }}">
                    <span class="sr-only">{{ __('Vous êtes ici :') }}</span>
                    <a href="{{ route('home') }}">{{ __('Accueil') }}</a> › <span aria-current="page">{{ __($crumb) }}</span>
                </nav>
            @endif

            {{ $slot }}

            @if ($backToTop)
                <p class="back-top"><a href="#contenu"><x-icon name="chevron-right" /> {{ __('Revenir en haut de la page') }}</a></p>
            @endif

            @if ($installBar)
                {{-- Installation de l'application : affiché par public/js/app.js quand c'est le moment. --}}
                <div class="install" id="install" hidden>
                    <span class="icon-bubble icon-bubble-primary"><x-icon name="download" /></span>
                    <p data-install-android>
                        <strong>{{ __("Installer l'application") }}</strong>
                        <span class="install-more">{{ __("Ouvrez :platform directement depuis l'écran d'accueil de votre téléphone.", ['platform' => config('platform.name')]) }}</span>
                    </p>
                    <p data-install-ios hidden>
                        <strong>{{ __("Ajouter à l'écran d'accueil") }}</strong>
                        {{ __('Sur iPhone : touchez « Partager »') }} <x-icon name="share" :label="__('Partager')" />{{ __(", puis « Sur l'écran d'accueil ».") }}
                        <a href="{{ route('install') }}">{{ __('Voir comment faire') }}</a>
                    </p>
                    <a href="{{ route('install') }}" class="btn" data-install-button>{{ __('Installer') }}</a>
                    <button type="button" class="install-close" data-install-close title="{{ __('Fermer') }}"><x-icon name="close" :label="__('Fermer')" /></button>
                </div>
            @endif
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <x-logo variant="footer" />
                    <p class="footer-tagline">{{ __((string) config('platform.brand.tagline')) }}</p>
                </div>
                @php($contact = \App\Support\SiteSettings::contact())
                <ul class="footer-list">
                    @if ($contact['address'])
                        <li><x-icon name="pin" /> <span>{{ $contact['address'] }}</span></li>
                    @endif
                    <li><x-icon name="clock" /> <span>{{ __($contact['hours']) }}</span></li>
                    @if ($contact['phones'])
                        {{-- Un numéro par ligne, chacun facile à toucher. --}}
                        <li><x-icon name="phone" />
                            <span class="footer-phones">
                                @foreach ($contact['phones'] as $phone)
                                    <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>
                                @endforeach
                            </span>
                        </li>
                    @endif
                    @if ($contact['email'])
                        <li><x-icon name="mail" /> <a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></li>
                    @endif
                </ul>
                <ul class="footer-links">
                    @if ($contact['whatsapp'])
                        <li><a href="{{ \App\Support\WhatsApp::url($contact['whatsapp']) }}" target="_blank" rel="noopener">WhatsApp</a></li>
                    @endif
                    <li><a href="{{ route('contact') }}">{{ __('Contact') }}</a></li>
                    <li><a href="{{ route('about') }}">{{ __('À propos') }}</a></li>
                    @if (app()->getLocale() === 'fr')<li><a href="{{ route('guides.index') }}">{{ __('Guides gratuits') }}</a></li>@endif
                    <li><a href="{{ route('reviews.index') }}">{{ __('Avis des élèves') }}</a></li>
                    <li><a href="{{ route('ambassador.join') }}">{{ __('Devenir ambassadeur') }}</a></li>
                    <li><a href="{{ route('privacy') }}">{{ __('Confidentialité') }}</a></li>
                    <li data-install-link-item><a href="{{ route('install') }}" data-install-link>{{ __("Installer l'application") }}</a></li>
                </ul>
                @if (request()->routeIs(...(array) config('platform.contact.social_routes', [])))
                    <x-social-links class="footer-links" />
                @endif
                @if (app()->getLocale() === 'fr')
                @guest
                    {{-- Visiteurs (et moteurs de recherche) : les pages « Apprendre l'anglais » de chaque pays. --}}
                    <ul class="footer-links footer-countries" aria-label="Apprendre l'anglais dans votre pays">
                        @foreach (\App\Support\CountryPage::all() as $countryPage)
                            <li><a href="{{ route('country', $countryPage->slug) }}">{{ $countryPage->heading }}</a></li>
                        @endforeach
                    </ul>
                    <ul class="footer-links footer-countries" aria-label="Pages utiles">
                        <li><a href="{{ route('courses-help') }}">Aide aux cours d'anglais</a></li>
                        <li><a href="{{ route('interview') }}">Préparer un entretien en anglais</a></li>
                    </ul>
                @endguest
                @endif
            </div>
            <x-lang-switch class="footer-lang" />
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} {{ config('platform.name') }} — {{ __("Apprenez l'anglais à l'oral, depuis votre téléphone.") }}</p>
                @if (config('platform.brand.developer'))
                    <p class="footer-signature">{{ __('Développé par') }} <strong>{{ config('platform.brand.developer') }}</strong></p>
                @endif
            </div>
        </div>
    </footer>

    @if ($tabbar)
        <nav class="tabbar" aria-label="{{ __("Navigation de l'espace apprenant") }}">
            <a href="{{ route('dashboard') }}" @class([$tab('dashboard')]) @if (request()->routeIs('dashboard')) aria-current="page" @endif><x-icon name="home" /> {{ __('Mon espace') }}</a>
            <a href="{{ route('program.show') }}" @class([$tab('program.*')]) @if (request()->routeIs('program.*')) aria-current="page" @endif><x-icon name="calendar" /> {{ __('Programme') }}</a>
            <a href="{{ route('lessons.history') }}" @class([$tab('lessons.history')]) @if (request()->routeIs('lessons.history')) aria-current="page" @endif><x-icon name="list" /> {{ __('Séances') }}</a>
            <a href="{{ route('contact') }}" @class([$tab('contact')]) @if (request()->routeIs('contact')) aria-current="page" @endif><x-icon name="whatsapp" /> {{ __('Aide') }}</a>
        </nav>
    @endif
</body>
</html>
