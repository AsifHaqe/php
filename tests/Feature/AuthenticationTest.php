<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_doctors_are_redirected_to_their_dashboard(): void
    {
        $doctor = User::factory()->create(['usertype' => '2']);

        $response = $this->actingAs($doctor)->get(route('dashboard'));

        $response->assertRedirect(route('doctor.dashboard'));
    }

    public function test_doctors_cannot_access_admin_appointment_routes(): void
    {
        $doctor = User::factory()->create(['usertype' => '2']);

        $this->actingAs($doctor)
            ->get(route('show_appointment'))
            ->assertForbidden();
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_are_logged_out_and_redirected_to_home(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_admin_is_logged_out_and_redirected_to_home(): void
    {
        $admin = User::factory()->create(['usertype' => '1']);

        $response = $this->actingAs($admin)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
