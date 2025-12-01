<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Inertia\Inertia;

class MemberController extends Controller
{
    public function index(Project $project) {
        $project->load('members:id,name,email');

        return Inertia::render('Project/Member', [
            'project' => $project,
        ]);
    }

    public function destroy(Project $project, User $user) {
        $project->load('members');

        $project->members()->detach($user->id);

        return redirect()->back();
    }
}
