<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'university', 'major'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function semesters()
    {
        return $this->hasMany(Semester::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
    public function groupProjects()
    {
        return $this->belongsToMany(GroupProject::class, 'group_project_members')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function internships()
    {
        return $this->hasMany(Internship::class);
    }

    public function careerGoals()
    {
        return $this->hasMany(CareerGoal::class);
    }

    public function finalProjects()
    {
        return $this->hasMany(FinalProject::class);
    }
    public function isPremium(): bool
    {
        return in_array($this->role, ['premium', 'admin'], true);
    }

    public function documentQuota(): int
    {
        return $this->isPremium() ? 200 : 15; // Free: 15 dokumen, Premium: 200 dokumen
    }
    }
