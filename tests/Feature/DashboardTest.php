<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_examinateurs_are_redirected_to_and_can_view_their_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'examinateur']);
        $this->actingAs($user);

        $this->get(route('dashboard'))
            ->assertRedirect(route('examinateur.dashboard'));

        $this->get(route('examinateur.dashboard'))
            ->assertOk()
            ->assertSeeText('Tableau de bord Examinateur')
            ->assertSeeText('Se déconnecter')
            ->assertSee('action="'.route('logout').'"', false);
    }

    public function test_collaborateurs_are_redirected_to_and_can_view_their_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'collaborateur']);
        $this->actingAs($user);

        $this->get(route('dashboard'))
            ->assertRedirect(route('collaborateur.dashboard'));

        $this->get(route('collaborateur.dashboard'))
            ->assertOk()
            ->assertSeeText('Tableau de bord Collaborateur')
            ->assertSeeText('Se déconnecter')
            ->assertSee('action="'.route('logout').'"', false);
    }
}
