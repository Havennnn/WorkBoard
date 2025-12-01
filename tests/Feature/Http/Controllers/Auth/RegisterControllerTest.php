<?php

namespace Tests\Feature\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class RegisterControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test if register page is being shown
     */
    public function test_register_page_is_being_shown(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);

        $response->assertInertia(function (AssertableInertia $page) {
            $page->component('Auth/Register');
        });
    }

    /**
     * A basic test if use is being registered properly
     */
    public function test_register_a_user_and_redirect_to_dashboard()
    {
        $payload = [
            'name' => 'testing',
            'email' => 'test@test.com',
            'password' => 'password',
            'password_confirmation' => 'password'
        ];

        $response = $this->post('/register', $payload);

        $response->assertStatus(302);
        $response->assertRedirect(route('projects.index'));

        $this->assertAuthenticated();
        $this->assertAuthenticatedAs(User::whereEmail('test@test.com')->first());

        $this->assertDatabaseHas('users', [
            'name' => 'testing',
            'email' => 'test@test.com'
        ]);
    }
}
