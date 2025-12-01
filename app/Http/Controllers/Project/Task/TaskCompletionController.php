<?php

namespace App\Http\Controllers\Project\Task;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Project;

class TaskCompletionController extends Controller
{
    public function done(Project $project, Task $task) {
        $task->update([
            'status' => 'completed',
        ]);

        return redirect()->back();
    }

    public function undone(Project $project, Task $task) {
        $task->update([
            'status' => 'pending',
        ]);

        return redirect()->back();
    }
}
