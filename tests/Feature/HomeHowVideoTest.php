<?php

namespace Tests\Feature;

use App\Models\LessonVideo;
use App\Models\PresentationVideo;
use App\Providers\AppServiceProvider;
use App\Support\SiteSettings;
use App\Support\Videos\SiteVideos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Accueil de l'édition partenaire : « Voir comment ça marche » ouvre la vidéo de présentation dans une fenêtre sur la
 * page même (public/js/how-dialog.js), rien n'est téléchargé avant le toucher ; sans vidéo, le lien vers la page.
 */
class HomeHowVideoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        config(['filesystems.private_disk' => 'local', 'platform.edition' => 'partner']);
        (new AppServiceProvider($this->app))->boot();
        SiteSettings::flush();
    }

    private function siteVideo(): PresentationVideo
    {
        $video = PresentationVideo::query()->create(['key' => 'mutovox', 'title' => 'MUTOVOX en 5 minutes', 'status' => LessonVideo::READY, 'duration_seconds' => 207]);
        Storage::disk('local')->put(SiteVideos::path($video, 'video'), 'mp4');
        Storage::disk('local')->put(SiteVideos::path($video, 'apercu'), 'jpeg');
        $this->assertTrue(app(SiteVideos::class)->markReady($video));

        return $video->fresh();
    }

    public function test_the_link_opens_the_video_on_the_home_page_without_loading_it_before(): void
    {
        $this->siteVideo();

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('Voir comment ça marche', $html);
        $this->assertStringContainsString('data-how-play', $html);
        $this->assertStringContainsString('data-src="'.route('how.video', 'mutovox').'"', $html);
        $this->assertStringContainsString('href="'.route('how').'#mutovox"', $html);
        $this->assertStringContainsString('id="how-dialog"', $html);
        $this->assertStringContainsString('js/how-dialog.js', $html);
        $this->assertStringContainsString('3 minutes 27', $html);
        // Aucune vidéo dans la page avant le toucher.
        $this->assertStringNotContainsString('<video', $html);
        // À la fin de la vidéo : l'évaluation gratuite.
        $this->assertStringContainsString('Passer mon évaluation gratuite', $html);
    }

    public function test_without_a_ready_video_the_link_leads_to_the_page(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('href="'.route('how').'"', $html);
        $this->assertStringNotContainsString('id="how-dialog"', $html);
        $this->assertStringNotContainsString('how-dialog.js', $html);
    }

    public function test_in_english_the_link_leads_to_the_page_since_the_video_is_in_french(): void
    {
        $this->siteVideo();

        $html = $this->get('/?lang=en')->assertOk()->getContent();

        $this->assertStringContainsString('See how it works', $html);
        $this->assertStringNotContainsString('id="how-dialog"', $html);
    }
}
