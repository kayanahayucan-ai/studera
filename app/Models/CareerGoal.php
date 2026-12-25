<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerGoal extends Model
{
    protected $fillable = [
        'user_id', 'skill_or_goal', 'target_role', 'progress',
        'portfolio_url', 'cv_ready', 'linkedin_ready',
    ];

    protected function casts(): array
    {
        return [
            'cv_ready' => 'boolean',
            'linkedin_ready' => 'boolean',
        ];
    }
}
