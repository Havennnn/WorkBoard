<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\ProjectStoreRequest;
use App\Http\Requests\Project\ProjectUpdateRequest;
use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $projects = $request->user()->projects()
                ->with('owner:id,name')
                ->orderByPivot('created_at', 'desc')
                ->paginate(6)
                ->withQueryString();

        $invitations = $request->user()->projectInvitations()
                ->with('inviter:id,name')
                ->with('project:id,title')
                ->where('status', 'pending')
                ->get();

        return Inertia::render('Project/Index', [
            'projects' => $projects,
            'invitations' => $invitations,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Project/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProjectStoreRequest $request)
    {
        $data = $request->validated();

        $project = Project::create([
            'owner_id' => $request->user()->id,
            'title' => $data['title'],
            'description' => $data['description'],
            'due_date' => $data['due_date']
        ]);

        $project->members()->attach($request->user()->id, ['role' => 'owner']);

        return redirect(route('projects.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Project $project)
    {
        $project->load([
            'owner:id,name',
            'members:id,name,email',
        ]);

        $tasksQuery = $project->tasks()
            ->select('id', 'project_id', 'assignee_id', 'title', 'status', 'due_date')
            ->with(['assignee:id,name']);

        if ($request->user()->id !== $project->owner_id) {
            $tasksQuery->where('assignee_id', $request->user()->id);
        }

        $tasks = $tasksQuery->get();

        $role = $project->members
            ->firstWhere('id', auth()->id())
            ?->pivot
            ?->role;

        return Inertia::render('Project/Show', [
            'project' => $project,
            'tasks'   => $tasks,
            'isOwner' => $role === 'owner',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return Inertia::render('Project/Edit', [
            'project' => $project->only(['id', 'title', 'description', 'due_date']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProjectUpdateRequest $request, Project $project)
    {
        $data = $request->validated();

        $project->update([
            'title' => $data['title'],
            'description' => $data['description'],
            'due_date' => $data['due_date']
        ]);

        return redirect(route('projects.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->back();
    }
}
