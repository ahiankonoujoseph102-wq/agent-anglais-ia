<?php

namespace Tests\Feature\Live;

use App\Models\ConversationEvent;
use App\Models\User;
use App\Providers\AppServiceProvider;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * L'élève parle par-dessus le professeur : le professeur s'arrête et l'écoute (public/js/barge-in.js, comme
 * « Interrompre le professeur »). Activé dans l'édition partenaire ; Talkami inchangé tant que LIVE_BARGE_IN n'est pas réglée.
 */
class BargeInTest extends TestCase
{
    use RefreshDatabase;

    public function test_talkami_keeps_the_teacher_speaking_until_the_button(): void
    {
        $html = $this->actingAs(User::factory()->create())->get('/evaluation')->assertOk()->getContent();

        $this->assertStringContainsString('"barge_in":null', $html);
    }

    public function test_the_partner_edition_lets_the_learner_interrupt_by_speaking(): void
    {
        config(['platform.edition' => 'partner']);
        (new AppServiceProvider($this->app))->boot();
        SiteSettings::flush();

        $html = $this->actingAs(User::factory()->create())->get('/evaluation')->assertOk()->getContent();

        $this->assertStringContainsString('"barge_in":{"min_level":0.05', $html);
        $this->assertStringContainsString('js/barge-in.js', $html);
        $this->assertArrayHasKey('barge_in', ConversationEvent::KINDS);
        $this->assertArrayHasKey('barge_in_off', ConversationEvent::KINDS);

        $js = file_get_contents(public_path('js/live-session.js'));
        $this->assertStringContainsString('watchBargeIn(level);', $js);
        $this->assertStringContainsString('state.bargeIn?.learnerSpoke(now);', $js);
    }

    public function test_the_switch_can_turn_it_off_for_the_partner(): void
    {
        config(['platform.edition' => 'partner', 'platform.live.barge_in.enabled' => false]);
        (new AppServiceProvider($this->app))->boot();

        $html = $this->actingAs(User::factory()->create())->get('/evaluation')->getContent();

        $this->assertStringContainsString('"barge_in":null', $html);
    }
}
