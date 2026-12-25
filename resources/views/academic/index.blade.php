@extends('layouts.app')

@section('title', 'Akademik')
@section('page_title', 'Academic Management')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger py-2 small">
        {{ $errors->first() }}
    </div>
@endif

<!-- Ringkasan IPS / IPK & Pilih Semester -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-clean p-3 h-100">
            <div class="small text-secondary">IPK Kumulatif</div>
            <div class="fs-3 fw-bold mt-1">{{ $ipk !== null ? number_format($ipk, 2) : '-' }}</div>
            <div class="small text-secondary">Dihitung otomatis dari semua nilai</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-clean p-3 h-100">
            <div class="small text-secondary">IPS Semester Dipilih</div>
            <div class="fs-3 fw-bold mt-1">{{ $selectedSemester?->ips !== null ? number_format($selectedSemester->ips, 2) : '-' }}</div>
            <div class="small text-secondary">{{ $selectedSemester?->name ?? 'Belum ada semester' }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-clean p-3 h-100">
            <div class="small text-secondary mb-2">Tambah Semester Baru</div>
            <form method="POST" action="{{ route('academic.semesters.store') }}" class="d-flex gap-2">
                @csrf
                <input type="text" name="name" class="form-control form-control-sm" placeholder="Contoh: Semester 4" required>
                <input type="hidden" name="is_active" value="1">
                <button type="submit" class="btn btn-primary btn-sm text-nowrap">Tambah</button>
            </form>
        </div>
    </div>
</div>

<!-- Tab Semester -->
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    @foreach ($semesters as $sem)
        <a href="{{ route('academic.index', ['semester' => $sem->id]) }}"
           class="btn btn-sm {{ $selectedSemester?->id === $sem->id ? 'btn-dark' : 'btn-outline-secondary' }}">
            {{ $sem->name }}
            @if ($sem->is_active)
                <span class="badge text-bg-success ms-1">Aktif</span>
            @endif
        </a>
    @endforeach

    @if ($selectedSemester && ! $selectedSemester->is_active)
        <form method="POST" action="{{ route('academic.semesters.activate', $selectedSemester) }}" class="ms-auto">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-outline-primary btn-sm">Jadikan Semester Aktif</button>
        </form>
    @endif
</div>

<!-- Pengaturan Semester Terpilih -->
@if ($selectedSemester)
    <div class="card-clean p-3 mb-4">
        <form method="POST" action="{{ route('academic.semesters.update', $selectedSemester) }}" class="row g-2 align-items-end">
            @csrf
            @method('PATCH')
            <div class="col-md-4">
                <label class="form-label small mb-1">Nama Semester</label>
                <input type="text" name="name" value="{{ old('name', $selectedSemester->name) }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">IPS Hitungan (SKS Dinilai: {{ $selectedStats['graded_credits'] }}/{{ $selectedStats['credits'] }})</label>
                <input type="text" class="form-control form-control-sm bg-light" value="{{ $selectedStats['calculated_ips'] !== null ? number_format($selectedStats['calculated_ips'], 2) : '-' }}" readonly>
            </div>
            <div class="col-md-3">
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="semActiveCheck" {{ $selectedSemester->is_active ? 'checked' : '' }}>
                    <label class="form-check-label small" for="semActiveCheck">Semester aktif</label>
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-dark btn-sm w-100">Simpan Semester</button>
            </div>
        </form>
    </div>

    <div class="row g-4">
        <!-- Form Tambah Mata Kuliah -->
        <div class="col-lg-4">
            <div class="card-clean p-4">
                <h2 class="h6 fw-bold mb-3">Tambah Mata Kuliah</h2>
                <form method="POST" action="{{ route('academic.courses.store', $selectedSemester) }}">
                    @csrf
                    <div class="row g-2 mb-2">
                        <div class="col-4">
                            <label class="form-label small mb-1">Kode</label>
                            <input type="text" name="code" class="form-control form-control-sm" placeholder="IF301">
                        </div>
                        <div class="col-8">
                            <label class="form-label small mb-1">SKS</label>
                            <input type="number" name="credits" class="form-control form-control-sm" value="3" min="1" max="10" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small mb-1">Nama Mata Kuliah</label>
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="Pemrograman Web" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small mb-1">Dosen</label>
                        <input type="text" name="lecturer" class="form-control form-control-sm">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small mb-1">Hari</label>
                            <select name="day" class="form-select form-select-sm">
                                <option value="">-</option>
                                @foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $hari)
                                    <option value="{{ $hari }}">{{ $hari }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small mb-1">Ruang</label>
                            <input type="text" name="room" class="form-control form-control-sm" placeholder="Lab 1">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small mb-1">Mulai</label>
                            <input type="time" name="start_time" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small mb-1">Selesai</label>
                            <input type="time" name="end_time" class="form-control form-control-sm">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Simpan Mata Kuliah</button>
                </form>
            </div>
        </div>

        <!-- Daftar Mata Kuliah & Tugas -->
        <div class="col-lg-8">
            @forelse ($selectedSemester->courses as $course)
                <div class="card-clean p-4 mb-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 pb-3 border-bottom">
                        <div>
                            <div class="fw-bold">
                                {{ $course->name }}
                                @if ($course->code)
                                    <span class="text-secondary fw-normal small">({{ $course->code }})</span>
                                @endif
                            </div>
                            <div class="small text-secondary">
                                {{ $course->credits }} SKS &bull; {{ $course->day ?? '-' }}
                                @if ($course->start_time)
                                    {{ \Carbon\Carbon::parse($course->start_time)->format('H:i') }}
                                @endif
                                &bull; {{ $course->room ?? '-' }}
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <form method="POST" action="{{ route('academic.courses.grade', $course) }}" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="grade" class="form-select form-select-sm" style="width: 85px;" onchange="this.form.submit()">
                                    <option value="">Nilai</option>
                                    @foreach ($gradeOptions as $g)
                                        <option value="{{ $g }}" {{ $course->grade === $g ? 'selected' : '' }}>{{ $g }}</option>
                                    @endforeach
                                </select>
                            </form>

                            <form method="POST" action="{{ route('academic.courses.destroy', $course) }}" onsubmit="return confirm('Hapus mata kuliah ini beserta tugasnya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </div>

                    <!-- Daftar Tugas -->
                    <div class="pt-3">
                        <div class="small fw-semibold mb-2">Tugas ({{ $course->tasks->count() }})</div>
                        @foreach ($course->tasks as $task)
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-1 border-bottom">
                                <div class="small {{ $task->status === 'done' ? 'text-decoration-line-through text-secondary' : '' }}">
                                    {{ $task->title }}
                                    @if ($task->due_date)
                                        <span class="text-secondary">&bull; {{ $task->due_date->format('d M Y') }}</span>
                                    @endif
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <form method="POST" action="{{ route('academic.tasks.status', $task) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm py-0" style="font-size: 0.78rem;" onchange="this.form.submit()">
                                            <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>Dikerjakan</option>
                                            <option value="done" {{ $task->status === 'done' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                    </form>
                                    <form method="POST" action="{{ route('academic.tasks.destroy', $task) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger btn-sm p-0 px-1 text-decoration-none">&times;</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach

                        <!-- Form Tambah Tugas Cepat -->
                        <form method="POST" action="{{ route('academic.tasks.store', $course) }}" class="row g-2 mt-2">
                            @csrf
                            <div class="col-md-6">
                                <input type="text" name="title" class="form-control form-control-sm" placeholder="Tambah tugas baru..." required>
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="due_date" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-3 d-flex gap-1">
                                <select name="priority" class="form-select form-select-sm">
                                    <option value="medium">Sedang</option>
                                    <option value="high">Tinggi</option>
                                    <option value="low">Rendah</option>
                                </select>
                                <button type="submit" class="btn btn-outline-primary btn-sm">+</button>
                            </div>
                        </form>
                    </div>
                </div>
            @empty
                <div class="card-clean p-4 text-center text-secondary small">
                    Belum ada mata kuliah di semester ini. Tambahkan dari form di sebelah kiri.
                </div>
            @endforelse
        </div>
    </div>
@else
    <div class="card-clean p-4 text-center text-secondary small">
        Buat semester pertamamu terlebih dahulu untuk mulai mencatat mata kuliah.
    </div>
@endif
@endsection
