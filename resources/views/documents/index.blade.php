@extends('layouts.app')

@section('title', 'Dokumen Akademik')
@section('page_title', 'Academic Document Organizer')

@section('content')
@if (session('success'))
    <div class="alert alert-success py-2 small">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-clean p-4">
            <h2 class="h6 fw-bold mb-3">Unggah Dokumen</h2>
            <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-2">
                    <label class="form-label small mb-1">Judul Dokumen</label>
                    <input type="text" name="title" class="form-control form-control-sm" placeholder="Contoh: KHS Semester 2" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small mb-1">Folder / Kategori</label>
                    <select name="folder" class="form-select form-select-sm" required>
                        @foreach ($folders as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small mb-1">Semester (Opsional)</label>
                    <select name="semester_id" class="form-select form-select-sm">
                        <option value="">Umum / Lintas Semester</option>
                        @foreach ($semesters as $sem)
                            <option value="{{ $sem->id }}">{{ $sem->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small mb-1">File (PDF, JPG, PNG, DOC, DOCX — maks 10MB)</label>
                    <input type="file" name="file" class="form-control form-control-sm" required>
                </div>
                <button type="submit" class="btn btn-primary btn-sm w-100">Unggah File</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-clean p-4">
            <form method="GET" action="{{ route('documents.index') }}" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari judul atau nama file...">
                </div>
                <div class="col-md-3">
                    <select name="folder" class="form-select form-select-sm">
                        <option value="">Semua Folder</option>
                        @foreach ($folders as $key => $label)
                            <option value="{{ $key }}" {{ $folder === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="semester_id" class="form-select form-select-sm">
                        <option value="">Semua Semester</option>
                        @foreach ($semesters as $sem)
                            <option value="{{ $sem->id }}" {{ (string) $semesterId === (string) $sem->id ? 'selected' : '' }}>{{ $sem->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark btn-sm w-100">Filter</button>
                </div>
            </form>

            <div class="list-group list-group-flush">
                @forelse ($documents as $doc)
                    <div class="list-group-item px-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <div class="fw-medium">{{ $doc->title }}</div>
                            <div class="small text-secondary">
                                <span class="badge text-bg-light border">{{ $folders[$doc->folder] ?? $doc->folder }}</span>
                                {{ $doc->semester?->name ?? 'Umum' }} • {{ number_format($doc->file_size / 1024, 1) }} KB
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('documents.download', $doc) }}" class="btn btn-outline-primary btn-sm">Unduh</a>
                            <form method="POST" action="{{ route('documents.destroy', $doc) }}" onsubmit="return confirm('Hapus dokumen ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-secondary small py-4">Belum ada dokumen yang cocok dengan filter.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
