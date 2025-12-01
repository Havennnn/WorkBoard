<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectInvitation extends Model
{
    /** @use HasFactory<\Database\Factories\ProjectInvitationFactory> */
    use HasFactory;

    protected $fillable = [
        'inviter_id',
        'invitee_id',
        'project_id',
        'status'
    ];

    public function inviter() {
        return $this->belongsTo(User::class, 'inviter_id');
    }

    public function invitee() {
        return $this->belongsTo(User::class, 'invitee_id');
    }

    public function project() {
        return $this->belongsTo(Project::class);
    }
}
