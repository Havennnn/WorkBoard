<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Project\InvitationController;
use App\Http\Controllers\Project\InviteMemberController;
use App\Http\Controllers\Project\MemberController;
use App\Http\Controllers\Project\ProjectController;
use App\Http\Controllers\Project\Task\TaskCompletionController;
use App\Http\Controllers\Project\Task\TaskController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function() {
        return Inertia::render('Welcome');
    })->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LogoutController::class, 'destroy'])->name('logout');

    Route::resource('projects', controller: ProjectController::class);

    Route::post('/projects/{project}/invite', [InviteMemberController::class, 'store'])->name('projects.invite.store');

    Route::post('/invitations/{invitation}/accept', [InvitationController::class, 'accept'])->name('invitations.accept');
    Route::delete('/invitations/{invitation}/decline', [InvitationController::class, 'decline'])->name('invitations.decline');

    Route::get('projects/{project}/members', [MemberController::class, 'index'])->name('project.members');
    Route::delete('projects/{project}/members/{user}', [MemberController::class, 'destroy'])->name('project.kick');

    Route::post('/projects/{project}/tasks', [TaskController::class, 'store'])->name('task.store');
    Route::patch('/projects/{project}/tasks/{task}', [TaskController::class, 'update'])->scopeBindings()->name('task.update');
    Route::delete('/projects/{project}/tasks/{task}', [TaskController::class, 'destroy'])->scopeBindings()->name('task.destroy');

    Route::patch('/projects/{project}/tasks/{task}/done', [TaskCompletionController::class, 'done'])->scopeBindings()->name('task.done');
    Route::patch('/projects/{project}/tasks/{task}/undone', [TaskCompletionController   ::class, 'undone'])->scopeBindings()->name('task.undone');
});

/* 
Route::get('/debug-fire-notif', function () {
    event(new \App\Events\NotificationCreated([
        'id' => rand(1000,9999),
        'title' => 'Hello!',
        'body' => 'This is a test notification sent at ' . now(),
    ]));
    return 'notification fired';
}); */



