<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /** @use HasFactory<\Database\Factories\ProjectFactory> */
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'title',
        'description',
        'due_date'
    ];

    public function owner() {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members() {
        return $this->belongsToMany(User::class)->withPivot('role');
    }

    public function invitations()
    {
        return $this->hasMany(ProjectInvitation::class);
    }

    public function tasks() {
        return $this->hasMany(Task::class);
    }
}
