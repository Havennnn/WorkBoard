<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\ProjectInvitation;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
use Inertia\Inertia;

class InviteMemberController extends Controller
{
    public function store(Request $request, Project $project) {
        $validate = $request->validate([
            'email' => 'required|email|exists:users,email'
        ]); 

        $invitee = User::where('email', $validate['email'])->first();

        if ($project->members()->where('user_id', $invitee->id)->exists()) {
            return back()->withErrors([
                'email' => 'This user is already a member of this project.',
            ]);
        }

        $alreadyInvited = ProjectInvitation::where('project_id', $project->id)
            ->where('invitee_id', $invitee->id)
            ->where('status', 'pending')
            ->first();

        if ($alreadyInvited) {
            return back()->withErrors([
                'email' => 'This user is already a invited to this project.',
            ]);
        }

        ProjectInvitation::create([
            'inviter_id' => $request->user()->id,
            'invitee_id' => $invitee->id,
            'project_id' => $project->id,
            'status' => 'pending'
        ]);

        return redirect(route('projects.show', $project));
    }
}
