<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory(10)->create();

        $projects = Project::factory(50)->recycle($user)->create();

        foreach ($projects as $project) {
        $project->members()->attach($project->owner_id, [
                'role' => 'owner',
            ]);
        }

        Task::factory(10)->create([
            'project_id' => 25,
            'title' => 'Sample Task',
            'status' => 'pending',
            'due_date' => now()->addWeek(),
        ]);
    }
}
