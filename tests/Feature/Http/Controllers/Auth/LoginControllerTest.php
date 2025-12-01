<?php

namespace Tests\Feature\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class LoginControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_login_page_is_being_shown(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);

        $response->assertInertia(function (AssertableInertia $page) {
            $page->component('Auth/Login');
        });
    }

    /**
     * A basic test if use is being registered properly
     */
    public function test_login_a_user_and_redirect_to_dashboard()
    {
        $user = User::factory()->create([
            'email' => 'test@test.com',
            'password' => bcrypt('password'),
        ]);

        $payload = [
            'email' => 'test@test.com',
            'password' => 'password',
        ];

        $response = $this->post('/login', $payload);

        $response->assertRedirect(route('projects.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_if_credential_error_showing_correctly()
    {
        User::factory()->create([
            'email' => 'test@test.com',
            'password' => bcrypt('password'),
        ]);

        $payload = [
            'email' => 'test@test1.com',
            'password' => 'password1',
        ];

        $response = $this->post('/login', $payload);

        $response->assertSessionHasErrors([
            'message' => 'Incorrect Credentials.'
        ]);
    }
}
