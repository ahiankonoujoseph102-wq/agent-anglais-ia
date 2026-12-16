<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use App\Support\Avatar;
use App\Support\BrandColors;
use App\Support\SiteSettings;
use App\Support\Videos\LessonVideos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Édition partenaire (PLATFORM_EDITION=partner) : coordonnées et responsable des données de la partenaire, sa carte
 * sur l'accueil, « À propos » et Contact ; mêmes numéros de paiement ; elle remplace le fondateur partout.
 */
class PartnerEditionTest extends TestCase
{
    use RefreshDatabase;

    private function partnerEdition(): void
    {
        config(['platform.edition' => 'partner']);
        (new AppServiceProvider($this->app))->boot();
        SiteSettings::flush();
    }

    public function test_without_the_switch_talkami_is_unchanged(): void
    {
        $this->get('/contact')->assertOk()->assertSee('contact@talkami.net')->assertDontSee('tinebossa@gmail.com')->assertDontSee('Ablavi');
        $this->get('/')->assertDontSee('Votre interlocutrice');
    }

    public function test_the_partner_edition_shows_her_contact_details_and_her_card(): void
    {
        $payment = config('payment.countries.TG.operators');
        $this->partnerEdition();

        $this->get('/contact')->assertOk()
            ->assertSee('mailto:tinebossa@gmail.com', false)
            ->assertSee('+228 90 69 57 34')
            ->assertSee('Ablavi vous répond')
            ->assertSee('Bossa Ablavi Alipossi, fondatrice de MUTOVOX')
            ->assertDontSee('contact@talkami.net')
            ->assertDontSee('Adidogomé');

        $this->get('/')->assertOk()->assertSee('Votre interlocutrice')->assertSee('images/partenaire-bossa-ablavi-alipossi.webp', false);
        $this->get('/a-propos')->assertOk()->assertSee('Votre interlocutrice pour MUTOVOX')
            ->assertDontSee('tiktok.com', false)->assertDontSee('whatsapp.com/channel', false);
        $this->get('/')->assertSee('course-plus-light', false);
        $this->get('/confidentialite')->assertOk()->assertSee('Bossa Ablavi Alipossi')->assertSee('mailto:tinebossa@gmail.com', false);

        // Lien de récupération de l'administratrice et vidéos : jamais l'adresse privée du fondateur.
        $this->assertSame('tinebossa@gmail.com', config('admin.recovery.email'));
        $this->assertSame('tinebossa@gmail.com', config('videos.mail.to'));

        // Paiement : mêmes numéros que Talkami (contrat de partenariat).
        $this->assertSame($payment, config('payment.countries.TG.operators'));
    }

    public function test_the_partner_edition_is_branded_mutovox(): void
    {
        $this->partnerEdition();

        // Nom, slogan, logos, icônes et image de partage de la partenaire ; jamais ceux de Talkami.
        $home = $this->get('/')->assertOk()
            ->assertSee('<title>Parlez anglais ou allemand avec Teacher Joe, chaque jour · MUTOVOX</title>', false)
            ->assertSee('Trouve ta voix, et parle au monde')
            ->assertSee('Parlez anglais ou allemand avec')
            ->assertSee('brand/mutovox/logo-horizontal-320.webp', false)
            ->assertSee('icons/mutovox/favicon-192.png', false)
            ->assertSee('images/partage-mutovox.jpg', false)
            ->assertDontSee('brand/logo-horizontal-320.webp', false)
            ->assertDontSee('partage-talkami', false);
        $this->assertStringNotContainsString('Talkami ·', $home->getContent());

        $manifest = $this->get('/manifest.webmanifest')->assertOk()->json();
        $this->assertSame('MUTOVOX', $manifest['name']);
        $this->assertStringContainsString('/icons/mutovox/icon-512.png', $manifest['icons'][1]['src']);

        // La partenaire est présentée partout comme fondatrice et conceptrice ; ni Talkami ni son fondateur.
        $this->get('/a-propos')->assertOk()
            ->assertSee('Teacher Joe a été conçu et programmé par Bossa Ablavi Alipossi, selon la méthode pédagogique de MUTOVOX.')
            ->assertSee('le courage')
            ->assertSee('Développé par')
            ->assertSee('"jobTitle":"Fondatrice de MUTOVOX"', false);
        foreach (['/', '/a-propos', '/contact', '/formules', '/a-propos?lang=en', '/?lang=de'] as $page) {
            $content = $this->get($page)->assertOk()->assertSee('Bossa Ablavi Alipossi')->getContent();
            $this->assertDoesNotMatchRegularExpression('/Talkami|Joseph|Ahiankonou/i', strip_tags($content), $page);
        }
        $this->assertSame('Bossa Ablavi Alipossi', config('platform.founder.name'));
        $this->get('/a-propos?lang=en')->assertOk()->assertSee('Find your voice. Speak the world.');

        foreach (['public/brand/mutovox/logo-horizontal-320.webp', 'public/brand/mutovox/logo-blanc-320.webp', 'public/brand/mutovox/logo-vertical.png',
            'public/icons/mutovox/favicon.ico', 'public/icons/mutovox/icon-192.png', 'public/icons/mutovox/icon-512.png',
            'public/icons/mutovox/icon-maskable-512.png', 'public/icons/mutovox/apple-touch-icon.png',
            'resources/pdf/mutovox/logo-blanc.png', 'public/images/partage-mutovox.jpg'] as $file) {
            $this->assertFileExists(base_path($file));
        }
    }

    public function test_the_partner_edition_dresses_the_teachers_in_mutovox_colors(): void
    {
        // Talkami : modèles, portraits et décor d'origine (aucune palette envoyée au navigateur).
        $this->assertSame('teacher3d/models/teacher-joe.glb', config('avatar.model.file'));
        $this->assertArrayNotHasKey('palette', Avatar::clientConfig()['model']);
        $this->get('/')->assertSee('images/teacher-joe.webp', false)->assertDontSee('images/mutovox/', false);

        $this->partnerEdition();

        $this->assertSame('teacher3d/models/mutovox/teacher-joe.glb', config('avatar.model.file'));
        $this->assertSame('teacher3d/models/mutovox/teacher-rose.glb', config('avatar.rose.file'));
        $this->assertSame(['accent' => '#ff6b4a', 'primary' => '#0a4f62', 'board' => '#0d3f4d'], Avatar::clientConfig()['model']['palette']);
        $this->assertStringContainsString('/teacher3d/models/mutovox/teacher-joe.glb', Avatar::clientConfig()['model']['url']);
        $this->assertSame('images/mutovox/teacher-rose.webp', config('teachers.list.rose.portrait'));
        $this->assertSame('images/mutovox/teacher-joe-pensif.webp', config('platform.brand.portrait_thinking'));
        $this->assertSame('#0a4f62', LessonVideos::avatar()['palette']['primary']);

        $this->get('/')->assertOk()
            ->assertSee('images/mutovox/teacher-joe.webp', false)
            ->assertDontSee('images/teacher-joe.webp', false);
        $this->get('/a-propos')->assertOk()->assertSee('images/mutovox/teacher-joe.webp', false);

        foreach (['public/teacher3d/models/mutovox/teacher-joe.glb', 'public/teacher3d/models/mutovox/teacher-rose.glb',
            'public/images/mutovox/teacher-joe.webp', 'public/images/mutovox/teacher-rose.webp',
            'public/images/mutovox/teacher-joe-pensif.webp'] as $file) {
            $this->assertFileExists(base_path($file));
        }
    }

    public function test_talkami_keeps_its_brand_without_the_switch(): void
    {
        $this->get('/')->assertOk()->assertSee('brand/logo-horizontal-320.webp', false)->assertDontSee('MUTOVOX');
        $this->assertSame('Talkami', config('platform.name'));
        $this->get('/')->assertDontSee('mutovox.css', false);
        $this->assertSame('<p style="background:#FF7A1A;color:#0E2A5C;">x</p>', BrandColors::apply('<p style="background:#FF7A1A;color:#0E2A5C;">x</p>'));
    }

    public function test_the_partner_edition_loads_the_mutovox_colors(): void
    {
        $this->partnerEdition();

        $this->assertFileExists(public_path('css/mutovox.css'));
        foreach (['logo-horizontal.png', 'logo-vertical.png', 'logo-blanc.png', 'symbole.png'] as $file) {
            $this->assertFileExists(base_path('docs/brand/mutovox/'.$file));
        }
        $this->get('/')->assertOk()->assertSee('css/mutovox.css', false)->assertSee('<meta name="theme-color" content="#0A4F62">', false);
        $this->get('/hors-connexion')->assertOk()->assertSee('css/mutovox.css', false);
        $this->assertSame('#0A4F62', $this->get('/manifest.webmanifest')->json('theme_color'));

        // E-mails et PDF : bleu pétrole et corail, texte du bouton corail lisible.
        $html = BrandColors::apply('<a style="background:#FF7A1A;color:#0E2A5C;">Go</a><h1 style="color:#0e2a5c">T</h1>');
        $this->assertSame('<a style="background:#FF6B4A;color:#04262F;">Go</a><h1 style="color:#0A4F62">T</h1>', $html);
    }

    public function test_the_partner_card_is_translated(): void
    {
        $this->partnerEdition();

        $this->get('/contact?lang=de')->assertOk()->assertSee('Ablavi antwortet Ihnen')->assertSee('Gründerin von MUTOVOX');
    }

    public function test_the_founder_club_group_is_not_seeded_in_a_partner_edition(): void
    {
        DB::table('settings')->where('key', 'club.whatsapp_link')->delete();
        config(['platform.edition' => 'partner']);

        (require database_path('migrations/2026_11_17_000001_add_subscribers_club_link_setting.php'))->up();

        $this->assertNull(DB::table('settings')->where('key', 'club.whatsapp_link')->value('value'));
    }
}
