<?php

namespace Tests\Feature\Http\Controllers\Project;

use App\Models\ProjectInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Project;
use App\Models\User;
use Tests\TestCase;

class InvitationControllerTest extends TestCase
{
    use RefreshDatabase;
    
    /**
     * A basic feature test example.
     */
    public function test_if_invitation_is_accepted(): void
    {
        $inviter = User::factory()->create();
        $invitee = User::factory()->create();
        
        $project = Project::factory()->for($inviter, 'owner')->create();

        $invitation = ProjectInvitation::factory()->create([
            'project_id' => $project->id,
            'invitee_id' => $invitee->id,
            'inviter_id' => $inviter->id,
            'status' => 'pending',
        ]);

        $this->actingAs($invitee);

        $response = $this->post(route('invitations.accept', $invitation));

        $this->assertDatabaseHas('project_invitations', [
            'id' => $invitation->id,
            'status' => 'accepted',
        ]);

        $this->assertDatabaseHas('project_user', [
            'project_id' => $project->id,
            'user_id' => $invitee->id,
            'role' => 'member'
        ]);

        $response->assertStatus(302);
    }

    public function test_if_invitation_is_decline(): void
    {
        $inviter = User::factory()->create();
        $invitee = User::factory()->create();
        
        $project = Project::factory()->for($inviter, 'owner')->create();

        $invitation = ProjectInvitation::factory()->create([
            'project_id' => $project->id,
            'invitee_id' => $invitee->id,
            'inviter_id' => $inviter->id,
            'status' => 'pending',
        ]);

        $this->actingAs($invitee);

        $response = $this->delete(route('invitations.decline', $invitation));

        $this->assertModelMissing($invitation);
        
        $response->assertStatus(302);
    }
}
