<?php

namespace Tests\Feature\Videos;

use App\Providers\AppServiceProvider;
use App\Support\SiteSettings;
use App\Support\Videos\PresentationScripts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Vidéos de présentation de l'édition partenaire (resources/videos/presentations-partner.php) : « mutovox » pour
 * « Comment ça marche », « proprietaire » pour la livraison ; jamais les vidéos de Talkami.
 */
class PartnerPresentationTest extends TestCase
{
    use RefreshDatabase;

    private function partnerEdition(): void
    {
        config(['platform.edition' => 'partner']);
        (new AppServiceProvider($this->app))->boot();
        SiteSettings::flush();
    }

    public function test_talkami_keeps_its_own_videos(): void
    {
        $this->assertArrayHasKey('talkami', PresentationScripts::definitions());
        $this->assertArrayNotHasKey('mutovox', PresentationScripts::definitions());
    }

    public function test_the_partner_edition_has_its_two_videos(): void
    {
        $this->partnerEdition();

        $this->assertSame(['mutovox', 'proprietaire'], array_keys(PresentationScripts::definitions()));
        $this->assertSame(['mutovox'], config('videos.presentations.site.keys'));
        $this->assertNull(config('videos.presentations.site.plans_link'));
    }

    public function test_every_scene_exists_and_no_forbidden_word_is_said(): void
    {
        $this->partnerEdition();
        $scenes = file_get_contents(base_path('tools/presentation/scenes.mjs'));

        foreach (['mutovox', 'proprietaire'] as $key) {
            $script = PresentationScripts::script($key, 'mutovox.laravel.cloud');
            $this->assertNotNull($script);

            foreach ($script['segments'] as $segment) {
                $this->assertTrue(
                    in_array($segment['scene'], ['wait', 'prepare.home'], true) || str_contains($scenes, "'{$segment['scene']}':"),
                    "Scène absente : {$segment['scene']}",
                );

                $spoken = mb_strtolower($segment['spoken']);

                foreach (['talkami', 'intelligence artificielle', 'gemini', 'openai', 'carte bancaire', 'garanti', 'certificat', 'diplôme', 'orange'] as $word) {
                    $this->assertStringNotContainsString($word, $spoken, "{$key} : {$word}");
                }
            }
        }
    }
}
