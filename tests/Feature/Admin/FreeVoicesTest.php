<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FreeVoicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_the_free_voices_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/voix-gratuites')->assertOk()
            ->assertSee('Les voix de ce téléphone')
            ->assertSee('Kokoro');
        $this->actingAs($admin)->get('/admin/voix')->assertOk()->assertSee('Essai des voix gratuites');
    }

    public function test_learners_cannot_open_it(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/voix-gratuites')->assertForbidden();
    }
}
