<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pages suivantes chargées d'avance (speculation rules) : seulement des pages publiques sans effet de bord, jamais le
 * choix de la langue, jamais l'administration ni un écran de séance ; connexion au professeur préparée sur la séance.
 */
class PrefetchTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_prefetch_only_safe_public_links(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        preg_match('#<script type="speculationrules">(.+?)</script>#s', $html, $match);
        $this->assertNotEmpty($match, 'Règles de chargement anticipé absentes.');
        $rules = json_decode($match[1], true, flags: JSON_THROW_ON_ERROR);
        $rule = $rules['prefetch'][0];

        $this->assertSame('moderate', $rule['eagerness']);
        $paths = array_column($rule['where']['and'][0]['or'], 'href_matches');
        $this->assertContains('/formules', $paths);
        foreach (['/espace', '/bienvenue', '/seance', '/evaluation', '/abonnement', '/admin', '/deconnexion'] as $private) {
            $this->assertNotContains($private, $paths);
            foreach ($paths as $path) {
                $this->assertFalse(str_starts_with($private, rtrim($path, '*')) && $path !== '/', "$path couvrirait $private");
            }
        }
        $this->assertStringContainsString('.lang-switch a', $rule['where']['and'][1]['not']['selector_matches']);
    }

    public function test_no_prefetch_in_the_administration(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/inscrits')->assertOk()->assertDontSee('speculationrules', false);
    }

    public function test_the_live_session_prepares_the_connection_to_the_teacher(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/evaluation')->assertOk()
            ->assertSee('<link rel="preconnect" href="https://generativelanguage.googleapis.com" crossorigin>', false)
            ->assertDontSee('speculationrules', false);
    }
}
