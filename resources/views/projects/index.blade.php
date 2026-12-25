@extends('layouts.app')

@section('title', 'Tugas Kelompok')
@section('page_title', 'Group Project Management')

@section('content')
@if (session('success'))
    <div class="alert alert-success py-2 small">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-lg-8 d-flex flex-wrap gap-2 align-items-center">
        @forelse ($projects as $proj)
            <a href="{{ route('projects.index', ['project' => $proj->id]) }}"
               class="btn btn-sm {{ $activeProject?->id === $proj->id ? 'btn-dark' : 'btn-outline-secondary' }}">
                {{ $proj->title }}
            </a>
        @empty
            <span class="text-secondary small">Belum ada proyek kelompok.</span>
        @endforelse
    </div>
    <div class="col-lg-4">
        <form method="POST" action="{{ route('projects.store') }}" class="d-flex gap-2">
            @csrf
            <input type="text" name="title" class="form-control form-control-sm" placeholder="Nama proyek kelompok baru..." required>
            <button class="btn btn-primary btn-sm text-nowrap">Buat</button>
        </form>
    </div>
</div>

@if ($activeProject)
    <div class="card-clean p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
            <div>
                <h1 class="h5 fw-bold mb-1">{{ $activeProject->title }}</h1>
                <div class="small text-secondary">{{ $activeProject->description ?? 'Tanpa deskripsi' }}</div>
            </div>
            <form method="POST" action="{{ route('projects.members.store', $activeProject) }}" class="d-flex gap-2">
                @csrf
                <input type="email" name="email" class="form-control form-control-sm" placeholder="Email anggota (terdaftar)" required>
                <button class="btn btn-outline-primary btn-sm text-nowrap">+ Anggota</button>
            </form>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4">
            @foreach ($activeProject->members as $member)
                <span class="badge text-bg-light border">{{ $member->name }} ({{ $member->pivot->role }})</span>
            @endforeach
        </div>

        <!-- Tambah Kartu Kanban -->
        <form method="POST" action="{{ route('projects.tasks.store', $activeProject) }}" class="row g-2 mb-4">
            @csrf
            <div class="col-md-5">
                <input type="text" name="title" class="form-control form-control-sm" placeholder="Judul kartu tugas Kanban..." required>
            </div>
            <div class="col-md-4">
                <select name="assignee_id" class="form-select form-select-sm">
                    <option value="">Assign anggota (opsional)</option>
                    @foreach ($activeProject->members as $member)
                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary btn-sm w-100">Tambah Kartu</button>
            </div>
        </form>

        <!-- 3 Kolom Kanban -->
        <div class="row g-3">
            @foreach (['todo' => 'To Do', 'doing' => 'In Progress', 'done' => 'Done'] as $colKey => $colLabel)
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="fw-semibold small mb-3">{{ $colLabel }}</div>
                        @foreach ($activeProject->tasks->where('status', $colKey) as $task)
                            <div class="bg-white border rounded-3 p-3 mb-2">
                                <div class="fw-medium small">{{ $task->title }}</div>
                                <div class="text-secondary small mt-1">{{ $task->assignee?->name ?? 'Belum di-assign' }}</div>
                                <form method="POST" action="{{ route('projects.tasks.status', $task) }}" class="mt-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="todo" {{ $task->status === 'todo' ? 'selected' : '' }}>To Do</option>
                                        <option value="doing" {{ $task->status === 'doing' ? 'selected' : '' }}>In Progress</option>
                                        <option value="done" {{ $task->status === 'done' ? 'selected' : '' }}>Done</option>
                                    </select>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Catatan Rapat -->
    <div class="card-clean p-4">
        <h2 class="h6 fw-bold mb-3">Catatan Rapat & Diskusi</h2>
        <form method="POST" action="{{ route('projects.notes.store', $activeProject) }}" class="row g-2 mb-3">
            @csrf
            <div class="col-md-4">
                <input type="text" name="title" class="form-control form-control-sm" placeholder="Topik rapat" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="content" class="form-control form-control-sm" placeholder="Ringkasan keputusan / aksi..." required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-dark btn-sm w-100">Simpan</button>
            </div>
        </form>
        @foreach ($activeProject->notes as $note)
            <div class="border-top py-2">
                <div class="fw-medium small">{{ $note->title }} <span class="text-secondary fw-normal">• {{ $note->author?->name }}</span></div>
                <div class="small text-secondary">{{ $note->content }}</div>
            </div>
        @endforeach
    </div>
@endif
@endsection
