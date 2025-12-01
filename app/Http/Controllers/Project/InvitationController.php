<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\ProjectInvitation;

class InvitationController extends Controller
{
    public function accept(ProjectInvitation $invitation)
    {
        if ($invitation->status !== 'pending') {
            return redirect()->route('projects.index');
        }

        $invitation->project->members()->syncWithoutDetaching([
            $invitation->invitee_id => ['role' => 'member'],
        ]);

        $invitation->update(['status' => 'accepted']);

        return redirect()->route('projects.show', $invitation->project);
    }

    public function decline(ProjectInvitation $invitation)
    {
        if ($invitation->status === 'pending') {
            $invitation->delete();
        }

        return redirect()->route('projects.index');
    }
}