<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'semester_id',
        'code',
        'name',
        'credits',
        'lecturer',
        'day',
        'start_time',
        'end_time',
        'room',
        'grade',
    ];

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
