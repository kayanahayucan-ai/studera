<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinalProject extends Model
{
    protected $fillable = [
        'user_id', 'title', 'advisor', 'stage', 'progress',
        'next_guidance_date', 'references_list', 'revision_notes',
    ];

    protected function casts(): array
    {
        return ['next_guidance_date' => 'date'];
    }
}
