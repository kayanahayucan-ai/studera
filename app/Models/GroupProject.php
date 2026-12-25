<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupProject extends Model
{
    protected $fillable = ['owner_id', 'title', 'description', 'deadline'];

    protected function casts(): array
    {
        return ['deadline' => 'date'];
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'group_project_members')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function tasks()
    {
        return $this->hasMany(ProjectTask::class);
    }

    public function notes()
    {
        return $this->hasMany(ProjectNote::class)->latest();
    }
}
