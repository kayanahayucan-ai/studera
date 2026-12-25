@extends('layouts.app')

@section('title', 'Paket & Kuota')
@section('page_title', 'Freemium Plan & Usage')

@section('content')
@if (session('success'))
    <div class="alert alert-success py-2 small">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-clean p-3">
            <div class="small text-secondary">Paket Saat Ini</div>
            <div class="fs-4 fw-bold text-uppercase mt-1">{{ $user->role }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-clean p-3">
            <div class="small text-secondary">Kuota Dokumen</div>
            <div class="fs-4 fw-bold mt-1">{{ $usage['documents_used'] }} / {{ $usage['documents_quota'] }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-clean p-3">
            <div class="small text-secondary">Semester &amp; Proyek Aktif</div>
            <div class="fs-4 fw-bold mt-1">{{ $usage['semesters_count'] }} Sem • {{ $usage['projects_count'] }} Proyek</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card-clean p-4 h-100 d-flex flex-column">
            <h1 class="h5 fw-bold mb-1">Free</h1>
            <p class="small text-secondary">Cocok untuk kebutuhan inti semester awal.</p>
            <ul class="small text-secondary mb-4">
                <li>Dashboard, Akademik, Keuangan &amp; Tugas Kelompok</li>
                <li>Penyimpanan dokumen hingga 15 file</li>
                <li>Grafik keuangan bulanan standar</li>
            </ul>
            <div class="mt-auto">
                @if ($user->role === 'premium')
                    <form method="POST" action="{{ route('billing.downgrade') }}">
                        @csrf
                        <button class="btn btn-outline-secondary btn-sm w-100">Kembali ke Free</button>
                    </form>
                @else
                    <span class="badge text-bg-light border">Paket Aktif</span>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-clean p-4 h-100 d-flex flex-column border-primary">
            <h2 class="h5 fw-bold mb-1">Premium</h2>
            <p class="small text-secondary">Untuk kapasitas arsip lebih besar &amp; persiapan kelulusan.</p>
            <ul class="small text-secondary mb-4">
                <li>Semua fitur Free</li>
                <li>Penyimpanan dokumen hingga 200 file</li>
                <li>Prioritas fitur analitik &amp; ekspor lanjutan</li>
            </ul>
            <div class="mt-auto">
                @if ($user->role === 'free')
                    <form method="POST" action="{{ route('billing.upgrade') }}">
                        @csrf
                        <button class="btn btn-primary btn-sm w-100">Aktifkan Premium</button>
                    </form>
                @else
                    <span class="badge text-bg-primary">Aktif</span>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
