<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Édition partenaire (PLATFORM_EDITION=partner) : coordonnées et responsable des données de la partenaire, sa carte
 * sur l'accueil, « À propos » et Contact ; mêmes numéros de paiement ; fondateur et Teacher Joe inchangés.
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
            ->assertSee('Bossa Ablavi Alipossi, partenaire de Talkami')
            ->assertDontSee('contact@talkami.net')
            ->assertDontSee('Adidogomé');

        $this->get('/')->assertOk()->assertSee('Votre interlocutrice')->assertSee('images/partenaire-bossa-ablavi-alipossi.webp', false);
        $this->get('/a-propos')->assertOk()->assertSee('Votre interlocutrice pour Talkami')
            // Le fondateur, qui a conçu Teacher Joe, reste nommé.
            ->assertSee('Joseph Ahiankonou');
        $this->get('/confidentialite')->assertOk()->assertSee('Bossa Ablavi Alipossi')->assertSee('mailto:tinebossa@gmail.com', false);

        // Lien de récupération de l'administratrice et vidéos : jamais l'adresse privée du fondateur.
        $this->assertSame('tinebossa@gmail.com', config('admin.recovery.email'));
        $this->assertSame('tinebossa@gmail.com', config('videos.mail.to'));

        // Paiement : mêmes numéros que Talkami (contrat de partenariat).
        $this->assertSame($payment, config('payment.countries.TG.operators'));
    }

    public function test_the_partner_card_is_translated(): void
    {
        $this->partnerEdition();

        $this->get('/contact?lang=de')->assertOk()->assertSee('Ablavi antwortet Ihnen')->assertSee('Partnerin von Talkami');
    }

    public function test_the_founder_club_group_is_not_seeded_in_a_partner_edition(): void
    {
        DB::table('settings')->where('key', 'club.whatsapp_link')->delete();
        config(['platform.edition' => 'partner']);

        (require database_path('migrations/2026_11_17_000001_add_subscribers_club_link_setting.php'))->up();

        $this->assertNull(DB::table('settings')->where('key', 'club.whatsapp_link')->value('value'));
    }
}
