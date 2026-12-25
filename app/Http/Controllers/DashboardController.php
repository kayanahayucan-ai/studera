<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $semesters = $user->semesters()
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->get();

        $activeSemester = $semesters->firstWhere('is_active', true) ?? $semesters->first();

        $courses = $activeSemester
            ? $activeSemester->courses()->withCount('tasks')->orderBy('day')->orderBy('start_time')->get()
            : collect();

        $courseIds = $courses->pluck('id');

        $upcomingTasks = Task::whereIn('course_id', $courseIds)
            ->where('status', '!=', 'done')
            ->with('course:id,name,code')
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        $stats = [
            'ips' => $activeSemester?->ips ?? '-',
            'credits' => $courses->sum('credits'),
            'courses_count' => $courses->count(),
            'pending_tasks' => Task::whereIn('course_id', $courseIds)->where('status', '!=', 'done')->count(),
        ];

        return view('dashboard.index', compact(
            'user',
            'semesters',
            'activeSemester',
            'courses',
            'upcomingTasks',
            'stats'
        ));
    }
}              
