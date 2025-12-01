<?php

namespace Tests\Feature\Http\Controllers\Project;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class InviteMemberControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_if_invite_member_page_is_shown(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $project = Project::factory()->for($user, 'owner')->create();

        $response = $this->get(route('projects.invite.show', $project));

        $response->assertStatus(200);

        $response->assertInertia(function (AssertableInertia $page) {
            $page->component('Project/Invite');
        });
    }

    public function test_if_inviting_member_is_working(): void
    {
        $inviter = User::factory()->create();

        $project = Project::factory()->for($inviter, 'owner')->create();

        $invitee = User::factory()->create(['email' => 'invitee@test.com']);

        $this->actingAs($inviter);

        $payload = [
            'email' => $invitee->email,
        ];

        $response = $this->post(route('projects.invite.store', $project), $payload);

        $this->assertDatabaseHas('project_invitations', [
            'inviter_id' => $inviter->id,
            'invitee_id' => $invitee->id,
            'project_id' => $project->id,
            'status' => 'pending'
        ]);
        
        $response->assertStatus(302);
    }
}
