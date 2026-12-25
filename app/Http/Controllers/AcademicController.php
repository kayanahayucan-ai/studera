<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Semester;
use App\Models\Task;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    // Sesuaikan bobot BC (umumnya 2.50 atau 2.75 sesuai peraturan kampus)
    private const GRADE_POINTS = [
        'A'  => 4.00,
        'A-' => 3.70,
        'B+' => 3.30,
        'B'  => 3.00,
        'BC' => 2.50,
        'B-' => 2.70,
        'C+' => 2.30,
        'C'  => 2.00,
        'D'  => 1.00,
        'E'  => 0.00,
    ];

    public function index(Request $request)
    {
        $user = $request->user();

        $semesters = $user->semesters()
            ->with(['courses' => fn ($q) => $q->orderBy('day')->orderBy('start_time')->with('tasks')])
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->get();

        $selectedSemester = $request->filled('semester')
            ? $semesters->firstWhere('id', (int) $request->semester)
            : ($semesters->firstWhere('is_active', true) ?? $semesters->first());

        $ipk = $this->calculateIpk($semesters);
        $gradeOptions = array_keys(self::GRADE_POINTS);

        $selectedStats = [
            'credits' => $selectedSemester?->courses->sum('credits') ?? 0,
            'graded_credits' => $selectedSemester
                ? $selectedSemester->courses->whereNotNull('grade')->sum('credits')
                : 0,
            'calculated_ips' => $selectedSemester
                ? $this->calculateSemesterIps($selectedSemester)
                : null,
        ];

        return view('academic.index', compact(
            'semesters',
            'selectedSemester',
            'ipk',
            'gradeOptions',
            'selectedStats'
        ));
    }

    public function storeSemester(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();
        $isActive = $request->boolean('is_active');

        if ($isActive) {
            $user->semesters()->update(['is_active' => false]);
        }

        $semester = $user->semesters()->create([
            'name' => $validated['name'],
            'is_active' => $isActive,
        ]);

        return redirect()
            ->route('academic.index', ['semester' => $semester->id])
            ->with('success', 'Semester berhasil ditambahkan.');
    }

    public function updateSemester(Request $request, Semester $semester)
    {
        abort_unless($semester->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'ips' => ['nullable', 'numeric', 'min:0', 'max:4'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();
        $isActive = $request->boolean('is_active');

        if ($isActive) {
            $user->semesters()->update(['is_active' => false]);
        }

        $semester->update([
            'name' => $validated['name'],
            'ips' => $validated['ips'] ?? $semester->ips,
            'is_active' => $isActive ?: $semester->is_active,
        ]);

        return redirect()
            ->route('academic.index', ['semester' => $semester->id])
            ->with('success', 'Detail semester diperbarui.');
    }

    public function activateSemester(Request $request, Semester $semester)
    {
        abort_unless($semester->user_id === $request->user()->id, 403);

        $request->user()->semesters()->update(['is_active' => false]);
        $semester->update(['is_active' => true]);

        return redirect()
            ->route('academic.index', ['semester' => $semester->id])
            ->with('success', "Semester {$semester->name} sekarang aktif.");
    }

    public function storeCourse(Request $request, Semester $semester)
    {
        abort_unless($semester->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:20'],
            'name' => ['required', 'string', 'max:120'],
            'credits' => ['required', 'integer', 'min:1', 'max:10'],
            'lecturer' => ['nullable', 'string', 'max:120'],
            'day' => ['nullable', 'string', 'max:20'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'room' => ['nullable', 'string', 'max:50'],
            'grade' => ['nullable', 'in:' . implode(',', array_keys(self::GRADE_POINTS))],
        ]);

        $semester->courses()->create($validated);
        $this->recalculateIps($semester);

        return redirect()
            ->route('academic.index', ['semester' => $semester->id])
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function updateCourseGrade(Request $request, Course $course)
    {
        abort_unless($course->semester->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'grade' => ['nullable', 'in:' . implode(',', array_keys(self::GRADE_POINTS))],
        ]);

        $course->update(['grade' => $validated['grade'] ?: null]);
        $this->recalculateIps($course->semester);

        return back()->with('success', 'Nilai mata kuliah diperbarui & IPS dihitung ulang.');
    }

    public function destroyCourse(Request $request, Course $course)
    {
        abort_unless($course->semester->user_id === $request->user()->id, 403);

        $semester = $course->semester;
        $course->delete();
        $this->recalculateIps($semester);

        return back()->with('success', 'Mata kuliah dihapus.');
    }

    public function storeTask(Request $request, Course $course)
    {
        abort_unless($course->semester->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', 'in:low,medium,high'],
        ]);

        $course->tasks()->create([
            'title' => $validated['title'],
            'due_date' => $validated['due_date'] ?? null,
            'priority' => $validated['priority'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function updateTaskStatus(Request $request, Task $task)
    {
        abort_unless($task->course->semester->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:pending,in_progress,done'],
        ]);

        $task->update(['status' => $validated['status']]);

        return back()->with('success', 'Status tugas diperbarui.');
    }

    public function destroyTask(Request $request, Task $task)
    {
        abort_unless($task->course->semester->user_id === $request->user()->id, 403);

        $task->delete();

        return back()->with('success', 'Tugas dihapus.');
    }

    private function calculateSemesterIps(Semester $semester): ?float
    {
        $courses = $semester->courses()->whereNotNull('grade')->get();
        $totalCredits = 0;
        $totalPoints = 0;

        foreach ($courses as $course) {
            if (isset(self::GRADE_POINTS[$course->grade])) {
                $totalCredits += $course->credits;
                $totalPoints += $course->credits * self::GRADE_POINTS[$course->grade];
            }
        }

        return $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : null;
    }

    private function recalculateIps(Semester $semester): void
    {
        $semester->update(['ips' => $this->calculateSemesterIps($semester)]);
    }

    private function calculateIpk($semesters): ?float
    {
        $totalCredits = 0;
        $totalPoints = 0;

        foreach ($semesters as $semester) {
            foreach ($semester->courses as $course) {
                if ($course->grade && isset(self::GRADE_POINTS[$course->grade])) {
                    $totalCredits += $course->credits;
                    $totalPoints += $course->credits * self::GRADE_POINTS[$course->grade];
                }
            }
        }

        return $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : null;
    }
}
