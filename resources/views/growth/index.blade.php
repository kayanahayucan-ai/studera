@extends('layouts.app')

@section('title', 'Magang, Karier & TA')
@section('page_title', 'Internship, Career & Final Project')

@section('content')
@if (session('success'))
    <div class="alert alert-success py-2 small">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<!-- 1. Internship Tracker -->
<div class="card-clean p-4 mb-4">
    <h1 class="h6 fw-bold mb-3">Internship Tracker</h1>
    <form method="POST" action="{{ route('growth.internships.store') }}" class="row g-2 mb-3">
        @csrf
        <div class="col-md-3"><input type="text" name="company" class="form-control form-control-sm" placeholder="Perusahaan" required></div>
        <div class="col-md-3"><input type="text" name="position" class="form-control form-control-sm" placeholder="Posisi" required></div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                @foreach (['wishlist','applied','interview','offered','rejected'] as $st)
                    <option value="{{ $st }}">{{ ucfirst($st) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><input type="date" name="deadline" class="form-control form-control-sm"></div>
        <div class="col-md-2"><button class="btn btn-primary btn-sm w-100">Tambah</button></div>
    </form>

    @foreach ($internships as $item)
        <div class="d-flex flex-wrap justify-content-between align-items-center py-2 border-top gap-2">
            <div>
                <div class="fw-medium small">{{ $item->position }} — {{ $item->company }}</div>
                <div class="small text-secondary">Deadline: {{ $item->deadline?->format('d M Y') ?? '-' }}</div>
            </div>
            <form method="POST" action="{{ route('growth.internships.status', $item) }}">
                @csrf @method('PATCH')
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach (['wishlist','applied','interview','offered','rejected'] as $st)
                        <option value="{{ $st }}" {{ $item->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </form>
        </div>
    @endforeach
</div>

<!-- 2. Career Development -->
<div class="card-clean p-4 mb-4">
    <h2 class="h6 fw-bold mb-3">Student Career Development</h2>
    <form method="POST" action="{{ route('growth.careers.store') }}" class="row g-2 mb-3">
        @csrf
        <div class="col-md-4"><input type="text" name="skill_or_goal" class="form-control form-control-sm" placeholder="Skill / Target (misal: Laravel & SQL)" required></div>
        <div class="col-md-3"><input type="text" name="target_role" class="form-control form-control-sm" placeholder="Target peran"></div>
        <div class="col-md-2"><input type="number" name="progress" class="form-control form-control-sm" min="0" max="100" value="25" required></div>
        <div class="col-md-3"><button class="btn btn-outline-primary btn-sm w-100">Simpan Target</button></div>
    </form>

    @foreach ($careerGoals as $goal)
        <div class="py-2 border-top">
            <div class="d-flex justify-content-between small mb-1">
                <span class="fw-medium">{{ $goal->skill_or_goal }}</span>
                <span class="text-secondary">{{ $goal->progress }}%</span>
            </div>
            <div class="progress" style="height: 6px;">
                <div class="progress-bar bg-primary" style="width: {{ $goal->progress }}%;"></div>
            </div>
        </div>
    @endforeach
</div>

<!-- 3. Final Project / Tugas Akhir -->
<div class="card-clean p-4">
    <h2 class="h6 fw-bold mb-3">Final Project Management (Tugas Akhir)</h2>
    <form method="POST" action="{{ route('growth.final-projects.store') }}" class="row g-2 mb-3">
        @csrf
        <div class="col-md-5"><input type="text" name="title" class="form-control form-control-sm" placeholder="Judul / ide penelitian tugas akhir" required></div>
        <div class="col-md-3"><input type="text" name="advisor" class="form-control form-control-sm" placeholder="Dosen pembimbing"></div>
        <div class="col-md-2">
            <select name="stage" class="form-select form-select-sm">
                <option value="idea">Ide</option>
                <option value="proposal">Proposal</option>
                <option value="bab1_3">Bab 1–3</option>
                <option value="bab4_5">Bab 4–5</option>
                <option value="defense">Sidang</option>
                <option value="completed">Selesai</option>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-dark btn-sm w-100">Simpan</button></div>
    </form>

    @foreach ($finalProjects as $fp)
        <div class="py-3 border-top">
            <div class="fw-medium small">{{ $fp->title }}</div>
            <div class="small text-secondary mb-2">Pembimbing: {{ $fp->advisor ?? '-' }} • Tahap: {{ strtoupper($fp->stage) }} • {{ $fp->progress }}%</div>
            <form method="POST" action="{{ route('growth.final-projects.update', $fp) }}" class="row g-2">
                @csrf @method('PATCH')
                <div class="col-md-3">
                    <select name="stage" class="form-select form-select-sm">
                        @foreach (['idea'=>'Ide','proposal'=>'Proposal','bab1_3'=>'Bab 1–3','bab4_5'=>'Bab 4–5','defense'=>'Sidang','completed'=>'Selesai'] as $k => $lbl)
                            <option value="{{ $k }}" {{ $fp->stage === $k ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2"><input type="number" name="progress" value="{{ $fp->progress }}" min="0" max="100" class="form-control form-control-sm"></div>
                <div class="col-md-5"><input type="text" name="revision_notes" value="{{ $fp->revision_notes }}" placeholder="Catatan revisi bimbingan..." class="form-control form-control-sm"></div>
                <div class="col-md-2"><button class="btn btn-outline-secondary btn-sm w-100">Update</button></div>
            </form>
        </div>
    @endforeach
</div>
@endsection
