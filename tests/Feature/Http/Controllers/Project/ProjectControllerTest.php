<?php

namespace Tests\Feature\Http\Controllers\Project;

use App\Models\Project;
use App\Models\ProjectInvitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class ProjectControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_if_project_list_is_being_listed(): void
    {
        $inviter = User::factory()->create();
        $invitee = User::factory()->create();

        $invitedProject = Project::factory()
            ->for($inviter, 'owner')
            ->create();
        
        $inviteeProjects = Project::factory()
            ->count(20)
            ->for($invitee, 'owner')
            ->create();

        $invitee->projects()->attach($inviteeProjects->pluck('id'));

        ProjectInvitation::factory()->create([
            'inviter_id' => $inviter->id,
            'invitee_id' => $invitee->id,
            'project_id' => $invitedProject->id,
            'status' => 'pending',
        ]);

        $this->actingAs($invitee);

        $response = $this->get('/projects');

        $response->assertStatus(200);

        $this->assertDatabaseHas('project_invitations', [
            'inviter_id' => $inviter->id,
            'invitee_id' => $invitee->id,
            'project_id' => $invitedProject->id,
            'status' => 'pending',
        ]);

        $response->assertInertia(function (AssertableInertia $page) {
            $page->component('Project/Index')
                ->has('invitations', 1)
                ->has('projects.data', 6);
        });
    }

    public function test_create_page_is_being_shown(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->get('/projects/create');

        $response->assertStatus(200);

        $response->assertInertia(function (AssertableInertia $page) {
            $page->component('Project/Create');
        });
    }

    public function test_store_project_is_being_stored(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $payload = [
            'title' => 'Testing #1',
            'description' => 'Lipsum Arem Oren Eel',
            'due_date' => now()->addWeek(),
        ];

        $response = $this->post('/projects', $payload);

        $response->assertStatus(302);

        $response->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('project_user', [
            'user_id' => $user->id,
            'role' => 'owner'
        ]);

        $this->assertDatabaseHas('projects', [
            'owner_id' => $user->id,
            'title' => 'Testing #1'
        ]);
    }

    public function test_project_page_is_being_shown(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $project = Project::factory()->for($user, 'owner')->create([
            'title' => 'testing',
            'description' => 'testing description',
            'due_date' => now()->addWeek()
        ]);

        $project->members()->attach($user->id);

        $response = $this->get(route('projects.show', $project));

        $response->assertStatus(200);

        $response->assertInertia(function (AssertableInertia $page) {
            $page->component('Project/Show')
            ->where('project.title', 'testing')
            ->where('project.description', 'testing description')
            ->has('project.members', 1);
        });
    }

    public function test_edit_page_is_being_shown(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $project = Project::factory()->for($user, 'owner')->create();

        $response = $this->get(route('projects.edit', $project));

        $response->assertStatus(200);

        $response->assertInertia(function (AssertableInertia $page) {
            $page->component('Project/Edit');
        });
    }

    public function test_project_is_being_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $project = Project::factory()->for($user, 'owner')->create([
            'title' => 'testing',
            'description' => 'testing description',
            'due_date' => now()->addWeek()
        ]);

        $payload = [
            'title' => 'Testing #1',
            'description' => 'Lipsum Arem Oren Eel',
            'due_date' => now()->addWeek(),
        ];

        $response = $this->patch(route('projects.update', $project), $payload);

        $response->assertStatus(302);

        $response->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'owner_id' => $user->id,
            'title' => 'Testing #1',
        ]);
    }

    public function test_project_is_being_deleted()
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $project = Project::factory()->for($user, 'owner')->create();

        $response = $this->delete(route('projects.destroy', $project));

        $response->assertRedirect();

        $this->assertModelMissing($project);
    }
}
