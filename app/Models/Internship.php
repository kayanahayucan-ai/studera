<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Internship extends Model
{
    protected $fillable = [
        'user_id', 'company', 'position', 'status',
        'deadline', 'interview_at', 'sks_conversion', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'interview_at' => 'datetime',
        ];
    }
}
