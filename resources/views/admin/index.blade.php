@extends('layouts.app')

@section('title', 'Panel Admin')
@section('page_title', 'Platform Administration')

@section('content')
@if (session('success'))
    <div class="alert alert-success py-2 small">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-2"><div class="card-clean p-3"><div class="small text-secondary">Users</div><div class="fs-5 fw-bold">{{ $stats['total_users'] }}</div></div></div>
    <div class="col-6 col-lg-2"><div class="card-clean p-3"><div class="small text-secondary">Premium</div><div class="fs-5 fw-bold">{{ $stats['premium_users'] }}</div></div></div>
    <div class="col-6 col-lg-2"><div class="card-clean p-3"><div class="small text-secondary">Dokumen</div><div class="fs-5 fw-bold">{{ $stats['documents_count'] }}</div></div></div>
    <div class="col-6 col-lg-2"><div class="card-clean p-3"><div class="small text-secondary">Proyek</div><div class="fs-5 fw-bold">{{ $stats['projects_count'] }}</div></div></div>
    <div class="col-6 col-lg-4"><div class="card-clean p-3"><div class="small text-secondary">Transaksi Tercatat</div><div class="fs-5 fw-bold">{{ $stats['transactions_count'] }}</div></div></div>
</div>

<div class="card-clean p-4">
    <h1 class="h6 fw-bold mb-3">Manajemen Pengguna &amp; Paket</h1>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr class="text-secondary small">
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Dokumen</th>
                    <th>Transaksi</th>
                    <th>Role / Paket</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td class="small fw-medium">{{ $u->name }}</td>
                        <td class="small text-secondary">{{ $u->email }}</td>
                        <td class="small">{{ $u->documents_count }}</td>
                        <td class="small">{{ $u->transactions_count }}</td>
                        <td style="width: 150px;">
                            <form method="POST" action="{{ route('admin.users.role', $u) }}">
                                @csrf @method('PATCH')
                                <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="free" {{ $u->role === 'free' ? 'selected' : '' }}>free</option>
                                    <option value="premium" {{ $u->role === 'premium' ? 'selected' : '' }}>premium</option>
                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>admin</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
</div>
@endsection
