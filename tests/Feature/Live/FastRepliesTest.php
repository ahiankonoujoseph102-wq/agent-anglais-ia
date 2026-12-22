<?php

namespace Tests\Feature\Live;

use App\Models\User;
use App\Support\Gemini\TeacherSetup;
use App\Support\Live\FastReplies;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FastRepliesTest extends TestCase
{
    use RefreshDatabase;

    private function mode(string $mode): void
    {
        SiteSettings::save([FastReplies::SETTING => $mode]);
    }

    public function test_off_by_default_nothing_changes(): void
    {
        $user = User::factory()->create();

        $this->assertSame('off', FastReplies::mode());
        $this->assertFalse(FastReplies::isOnFor($user));
        $this->assertSame(1400, TeacherSetup::silenceMs('unknown', $user));
        $this->assertSame(1600, TeacherSetup::silenceMs('A1', $user));

        $setup = TeacherSetup::assessment($user, 5);
        $this->assertSame(1400, $setup['realtimeInputConfig']['automaticActivityDetection']['silenceDurationMs']);
        $this->assertStringNotContainsString('QUICK, LIVELY REPLIES', $setup['systemInstruction']['parts'][0]['text']);
    }

    public function test_test_mode_only_for_staff_and_test_accounts(): void
    {
        $this->mode('test');
        $learner = User::factory()->create();
        $tester = User::factory()->create();
        $tester->forceFill(['is_test_account' => true])->save();

        $this->assertFalse(FastReplies::isOnFor($learner));
        $this->assertTrue(FastReplies::isOnFor($tester));
        $this->assertSame(1400, TeacherSetup::silenceMs('unknown', $learner));
        $this->assertSame(800, TeacherSetup::silenceMs('unknown', $tester));
    }

    public function test_all_mode_shortens_silences_and_adds_instructions(): void
    {
        $this->mode('all');
        $user = User::factory()->create();

        $this->assertSame(1000, TeacherSetup::silenceMs('A1', $user));
        $this->assertSame(900, TeacherSetup::silenceMs('A2', $user));
        $this->assertSame(700, TeacherSetup::silenceMs('B1', $user));
        $this->assertSame(600, TeacherSetup::silenceMs('C1', $user));
        // Sans apprenant (appel sans compte) : réglage d'origine.
        $this->assertSame(1400, TeacherSetup::silenceMs('unknown'));

        $setup = TeacherSetup::assessment($user, 5);
        $this->assertSame(800, $setup['realtimeInputConfig']['automaticActivityDetection']['silenceDurationMs']);
        $this->assertStringContainsString('QUICK, LIVELY REPLIES', $setup['systemInstruction']['parts'][0]['text']);
    }

    public function test_assessment_page_uses_shorter_end_of_turn(): void
    {
        $this->mode('all');
        $user = User::factory()->create();

        $page = $this->actingAs($user)->get('/evaluation')->assertOk()->getContent();
        // 0,8 seconde de silence + 0,5 de marge, jamais moins que end_of_turn_seconds (2).
        $this->assertMatchesRegularExpression('/"end_of_turn_seconds":2[,}]/', $page);
    }

    public function test_admin_can_choose_the_mode(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/reglages')->assertOk()->assertSee('Séance plus rapide');
        $this->actingAs($admin)->put('/admin/reglages', ['live' => ['fast_replies' => 'test']])->assertRedirect();
        $this->assertSame('test', FastReplies::mode());
    }
}
