<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::registration());
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
    }

    public function test_examinateur_can_register(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'John Doe',
            'email' => 'examinateur@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'examinateur',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();

        $user = User::where('email', 'examinateur@example.com')->firstOrFail();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'examinateur',
        ]);

        $this->assertDatabaseHas('examinateurs', [
            'user_id' => $user->id,
        ]);
    }

    public function test_collaborateur_can_register(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Jane Doe',
            'email' => 'collaborateur@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'collaborateur',
            'poste' => 'Développeur',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();

        $user = User::where('email', 'collaborateur@example.com')->firstOrFail();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'collaborateur',
        ]);

        $this->assertDatabaseHas('collaborateurs', [
            'user_id' => $user->id,
            'poste' => 'Développeur',
        ]);
    }

    public function test_registration_rejects_invalid_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Invalid User',
            'email' => 'invalid@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'administrateur',
        ]);

        $response->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', [
            'email' => 'invalid@example.com',
        ]);
    }

    public function test_collaborateur_registration_requires_poste(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Jane Doe',
            'email' => 'sansposte@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'collaborateur',
        ]);

        $response->assertSessionHasErrors('poste');

        $this->assertDatabaseMissing('users', [
            'email' => 'sansposte@example.com',
        ]);
    }
}
