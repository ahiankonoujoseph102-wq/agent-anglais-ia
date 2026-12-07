<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use App\Support\SiteSettings;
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
        $this->get('/a-propos')->assertOk()->assertSee('Votre interlocutrice pour MUTOVOX');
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

    public function test_talkami_keeps_its_brand_without_the_switch(): void
    {
        $this->get('/')->assertOk()->assertSee('brand/logo-horizontal-320.webp', false)->assertDontSee('MUTOVOX');
        $this->assertSame('Talkami', config('platform.name'));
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
