<?php

namespace Tests\Feature\Http\Controllers\Project\Task;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Tests\TestCase;
use Inertia\Testing\AssertableInertia;

class TaskControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_if_task_is_being_stored(): void
    {
        $user = User::factory()->create();
        $assignee = User::factory()->create();

        $project = Project::factory()->for($user, 'owner')->create();

        $this->actingAs($user);

        $assignee->projects()->attach($project->id);

        $payload = [
            'title' => 'Testing #1',
            'assignee_id' => $assignee->id,
            'due_date' => now()->addWeek()
        ];

        $response = $this->post(route('task.store', $project), $payload);

        $response->assertStatus(302);

        $response->assertRedirect(route('projects.show', $project));

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'assignee_id' => $assignee->id,
            'title' => 'Testing #1',
            'status' => 'pending',
            'due_date' => now()->addWeek()
        ]);
    }
}
