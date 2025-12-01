<?php

namespace App\Http\Controllers\Project\Task;

use App\Http\Requests\Project\Task\TaskStoreRequest;
use App\Http\Requests\Project\Task\TaskUpdateRequest;
use App\Models\Project;
use App\Models\Task;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(TaskStoreRequest $request, Project $project)
    {
        $data = $request->validated();

        if (! empty($data['assignee_id'])) {
            $isMember = $project->members()
                ->where('users.id', $data['assignee_id'])
                ->exists();

            if (! $isMember) {
                return back()->withErrors([
                    'assignee_id' => 'Selected user is not a member of this project.',
                ]);
            }
        }
        
        $project->tasks()->create([
            'title' => $data['title'],
            'assignee_id' => $data['assignee_id'] ?? null,
            'due_date' => $data['due_date'],
        ]);


        return redirect(route('projects.show', $project));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TaskUpdateRequest $request, Project $project)
    {
        $data = $request->validated();

        if (! empty($data['assignee_id'])) {
            $isMember = $project->members()
                ->where('users.id', $data['assignee_id'])
                ->exists();

            if (! $isMember) {
                return back()->withErrors([
                    'assignee_id' => 'Selected user is not a member of this project.',
                ]);
            }
        }
        
        $project->tasks()->update([
            'title' => $data['title'],
            'assignee_id' => $data['assignee_id'] ?? null,
            'due_date' => $data['due_date'],
        ]);

        return redirect(route('projects.show', $project));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project, Task $task)
    {
        $task->delete();

        return redirect()->back();
    }
}
