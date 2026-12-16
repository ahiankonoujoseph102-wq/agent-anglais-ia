<?php

namespace App\Providers;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Support\Admin\AdminAccess;
use App\Support\Alerts\PushTransport;
use App\Support\Alerts\WebPushTransport;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PushTransport::class, WebPushTransport::class);
    }

    /**
     * Bootstrap any application services.
     */
    /** Adresses privées du fondateur, valeurs par défaut de config/admin.php et config/videos.php. */
    private const FOUNDER_ADDRESSES = ['amitalk62@gmail.com', 'ahiankonoujoseph102@gmail.com'];

    public function boot(): void
    {
        // Édition partenaire : coordonnées et responsable des données de la partenaire (config/platform.php → partner).
        if (config('platform.edition') === 'partner') {
            config([
                'platform.contact' => array_replace((array) config('platform.contact'), (array) config('platform.partner.contact')),
                'platform.privacy' => array_replace((array) config('platform.privacy'), (array) config('platform.partner.privacy')),
            ]);

            // Marque de la partenaire (MUTOVOX) : nom, slogan, logos, icônes, image de partage.
            $brand = (array) config('platform.partner.brand');
            if (filled($brand['name'] ?? null)) {
                config([
                    'platform.name' => $brand['name'],
                    'platform.brand' => array_replace_recursive((array) config('platform.brand'), Arr::except($brand, ['name'])),
                ]);
            }

            // Professeurs en tenue MUTOVOX : modèles 3D, couleurs du décor, portraits fixes.
            $avatar = (array) config('platform.partner.avatar');
            foreach ((array) ($avatar['files'] ?? []) as $key => $file) {
                if (is_file(public_path($file))) {
                    config(["avatar.{$key}.file" => $file]);
                }
            }
            if (filled($avatar['palette'] ?? null)) {
                config(['avatar.palette' => $avatar['palette']]);
            }
            $portraits = array_filter((array) ($avatar['portraits'] ?? []), fn ($file) => is_file(public_path($file)));
            foreach (['joe', 'rose'] as $key) {
                if (isset($portraits[$key]) && config("teachers.list.{$key}")) {
                    config(["teachers.list.{$key}.portrait" => $portraits[$key]]);
                }
            }
            config(array_filter([
                'platform.brand.portrait' => $portraits['joe'] ?? null,
                'platform.brand.portrait_thinking' => $portraits['pensif'] ?? null,
            ]));

            // La partenaire est présentée partout comme fondatrice et conceptrice (décision du fondateur de Talkami,
            // décembre 2026) : « À propos », accueil, Contact, données structurées, réponse du professeur à
            // « Qui t'a créé ? », signature du pied de page. Aucune mention de Talkami ni de son fondateur.
            $partner = (array) config('platform.partner');
            config([
                'platform.founder' => [
                    'name' => $partner['name'] ?? null,
                    'platform' => null,
                    'role' => $partner['founder_role'] ?? 'Fondatrice',
                    'headline' => $partner['headline'] ?? null,
                    'city' => null,
                    'country' => $partner['country'] ?? null,
                    'country_code' => $partner['country_code'] ?? null,
                    'bio' => $partner['bio'] ?? null,
                    'photo' => $partner['photo'] ?? null,
                    'story' => [],
                ],
                'platform.brand.developer' => $partner['name'] ?? null,
                // Vidéos de présentation de l'édition (resources/videos/presentations-partner.php) : seule « mutovox »
                // va sur « Comment ça marche » ; la vidéo de livraison de la propriétaire n'y est jamais.
                'videos.presentations.site.keys' => ['mutovox'],
                'videos.presentations.site.intros.mutovox' => 'Tout :platform en quelques minutes : les langues, les professeurs, l\'évaluation gratuite, les formules, le paiement et une séance.',
                'videos.presentations.site.plans_link' => null,
                'videos.presentations.teacher_versions' => [],
                // Couleurs et logo des vidéos (fond bleu pétrole, accent corail, logo blanc MUTOVOX).
                // L'élève parle par-dessus le professeur : il s'arrête et l'écoute (LIVE_BARGE_IN=false le coupe).
                'platform.live.barge_in.enabled' => config('platform.live.barge_in.enabled') ?? true,
                'videos.render.background' => '#0A4F62',
                'videos.render.accent' => '#FF6B4A',
                'videos.render.bezel' => '#04262F',
                'videos.render.logo_white' => '../resources/pdf/mutovox/logo-blanc.png',
            ]);

            // Adresses du fondateur gardées par défaut dans la configuration : jamais pour une édition partenaire
            // (lien de récupération de l'administratrice, vidéos) ; une variable d'environnement choisie reste.
            foreach (['admin.recovery.email', 'videos.mail.to'] as $key) {
                if (in_array(config($key), self::FOUNDER_ADDRESSES, true)) {
                    config([$key => config('platform.partner.contact.email')]);
                }
            }
        }

        // Dates affichées en français (« 2 octobre 2026 »).
        Carbon::setLocale(config('app.locale'));

        // Production : liens en https:// et mode débogage toujours coupé (jamais de trace d'erreur affichée).
        if (config('app.force_https')) {
            URL::forceHttps();
        }

        if ($this->app->isProduction()) {
            config(['app.debug' => false]);

            // Tous les liens complets (e-mails, PDF des attestations, manifeste, partage) prennent l'adresse
            // officielle APP_URL, même pour une requête arrivée par une ancienne adresse.
            if (str_starts_with((string) config('app.url'), 'http')) {
                URL::forceRootUrl(rtrim((string) config('app.url'), '/'));
            }
        }

        // Signale les requêtes N+1 et les attributs inconnus hors production.
        Model::shouldBeStrict(! $this->app->isProduction());

        // Pagination en HTML simple (classes Bootstrap 4, sans Bootstrap), stylée par public/css/app.css.
        Paginator::useBootstrapFour();

        // Pages et boutons de l'administration permis à ce compte (administrateur : tout ; assistant : sa liste).
        Gate::define('admin-route', fn ($user, string $route) => AdminAccess::allows($user, $route));

        // Compteur de paiements en attente : en-tête et onglets de l'administration.
        View::composer(['components.layout', 'admin.nav'], function ($view) {
            $view->with('pendingPaymentsCount', auth()->user()?->isStaff()
                ? once(fn () => Payment::query()->where('status', PaymentStatus::Pending)->count())
                : 0);
        });
    }
}
