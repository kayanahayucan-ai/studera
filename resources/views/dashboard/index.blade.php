@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Ringkasan Mahasiswa')

@section('content')
<div class="mb-4">
    <div class="text-secondary small">
        {{ $activeSemester?->name ?? 'Belum ada semester aktif' }}
        @if($user->university) • {{ $user->university }} @endif
    </div>
    <h1 class="h4 fw-bold mt-1 mb-0">Halo, {{ $user->name }}</h1>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="small text-secondary">IPS Semester Aktif</div>
            <div class="fs-4 fw-bold mt-1">{{ $stats['ips'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="small text-secondary">Total SKS</div>
            <div class="fs-4 fw-bold mt-1">{{ $stats['credits'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="small text-secondary">Mata Kuliah</div>
            <div class="fs-4 fw-bold mt-1">{{ $stats['courses_count'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="small text-secondary">Tugas Aktif</div>
            <div class="fs-4 fw-bold mt-1">{{ $stats['pending_tasks'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-clean p-4">
            <h2 class="h6 fw-bold mb-3">Mata Kuliah Semester Ini</h2>
            @forelse($courses as $course)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div>
                        <div class="fw-medium">{{ $course->name }} <span class="text-secondary small">({{ $course->code }})</span></div>
                        <div class="small text-secondary">{{ $course->day ?? '-' }} • {{ $course->room ?? '-' }}</div>
                    </div>
                    <span class="badge text-bg-light border">{{ $course->credits }} SKS</span>
                </div>
            @empty
                <div class="text-secondary small">Belum ada mata kuliah di semester aktif.</div>
            @endforelse
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-clean p-4">
            <h2 class="h6 fw-bold mb-3">Deadline Terdekat</h2>
            @forelse($upcomingTasks as $task)
                <div class="py-2 border-bottom">
                    <div class="fw-medium">{{ $task->title }}</div>
                    <div class="small text-secondary">
                        {{ $task->course->name }} • {{ $task->due_date?->format('d M Y') ?? 'Tanpa tenggat' }}
                    </div>
                </div>
            @empty
                <div class="text-secondary small">Tidak ada tugas aktif.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
