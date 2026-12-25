@extends('layouts.app')

@section('title', 'Keuangan')
@section('page_title', 'Personal Finance Tracker')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h5 fw-bold mb-0">Keuangan Bulanan</h1>
        <div class="small text-secondary">Periode: {{ $month }}</div>
    </div>
    <form method="GET" action="{{ route('finance.index') }}" class="d-flex gap-2">
        <input type="month" name="month" value="{{ $month }}" class="form-control form-control-sm" onchange="this.form.submit()">
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="small text-secondary">Pemasukan</div>
            <div class="fs-5 fw-bold text-success mt-1">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="small text-secondary">Pengeluaran</div>
            <div class="fs-5 fw-bold text-danger mt-1">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="small text-secondary">Saldo Bersih</div>
            <div class="fs-5 fw-bold mt-1">Rp {{ number_format($balance, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="small text-secondary">Pemakaian Anggaran</div>
            <div class="fs-5 fw-bold mt-1">{{ $budgetUsagePct }}%</div>
            <div class="progress mt-2" style="height: 6px;">
                <div class="progress-bar {{ $budgetUsagePct > 85 ? 'bg-danger' : 'bg-primary' }}" style="width: {{ $budgetUsagePct }}%;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Chart.js -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card-clean p-4 h-100">
            <h2 class="h6 fw-bold mb-3">Arus Kas 6 Bulan Terakhir</h2>
            <canvas id="cashflowChart" height="140"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-clean p-4 h-100">
            <h2 class="h6 fw-bold mb-3">Pengeluaran per Kategori</h2>
            @if ($expenseByCategory->isNotEmpty())
                <canvas id="categoryChart" height="140"></canvas>
            @else
                <div class="d-flex align-items-center justify-content-center text-secondary small py-5">
                    Belum ada pengeluaran pada periode ini.
                </div>
            @endif
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <!-- Form Transaksi -->
        <div class="card-clean p-4 mb-3">
            <h2 class="h6 fw-bold mb-3">Catat Transaksi</h2>
            @php
                $defaultDate = $month === now()->format('Y-m')
                    ? now()->format('Y-m-d')
                    : $month . '-01';
            @endphp
            <form method="POST" action="{{ route('finance.transactions.store') }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label small mb-1">Jenis</label>
                    <select name="type" class="form-select form-select-sm" required>
                        <option value="expense" {{ old('type') === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                        <option value="income" {{ old('type') === 'income' ? 'selected' : '' }}>Pemasukan</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small mb-1">Kategori</label>
                    <input type="text" name="category" value="{{ old('category') }}" class="form-control form-control-sm" placeholder="Kos, Makan, Beasiswa..." required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small mb-1">Nominal (Rp)</label>
                        <input type="number" name="amount" value="{{ old('amount') }}" class="form-control form-control-sm" min="100" step="100" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small mb-1">Tanggal</label>
                        <input type="date" name="transaction_date" value="{{ old('transaction_date', $defaultDate) }}" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small mb-1">Catatan</label>
                    <input type="text" name="note" value="{{ old('note') }}" class="form-control form-control-sm" placeholder="Opsional">
                </div>
                <button type="submit" class="btn btn-primary btn-sm w-100">Simpan Transaksi</button>
            </form>
        </div>

        <!-- Anggaran & Target Tabungan -->
        <div class="card-clean p-4">
            <h2 class="h6 fw-bold mb-3">Anggaran &amp; Target Tabungan</h2>
            <form method="POST" action="{{ route('finance.budget.upsert') }}">
                @csrf
                <input type="hidden" name="month" value="{{ $month }}">
                <div class="mb-2">
                    <label class="form-label small mb-1">Batas Pengeluaran Bulanan (Rp)</label>
                    <input type="number" name="monthly_limit" value="{{ old('monthly_limit', $budgetLimit) }}" class="form-control form-control-sm" min="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small mb-1">Target Tabungan (Rp)</label>
                    <input type="number" name="savings_target" value="{{ old('savings_target', $savingsTarget) }}" class="form-control form-control-sm" min="0">
                </div>
                <button type="submit" class="btn btn-outline-primary btn-sm w-100">Simpan Anggaran</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-clean p-4">
            <h2 class="h6 fw-bold mb-3">Riwayat Transaksi</h2>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr class="text-secondary small">
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Catatan</th>
                            <th class="text-end">Nominal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $tx)
                            <tr>
                                <td class="small text-nowrap">{{ $tx->transaction_date->format('d M') }}</td>
                                <td class="small fw-medium">{{ $tx->category }}</td>
                                <td class="small text-secondary">{{ $tx->note ?? '-' }}</td>
                                <td class="small text-end fw-semibold {{ $tx->type === 'income' ? 'text-success' : 'text-danger' }}">
                                    {{ $tx->type === 'income' ? '+' : '-' }}Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('finance.transactions.destroy', $tx) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger btn-sm p-0 text-decoration-none">&times;</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary small py-4">Belum ada transaksi di bulan ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const monthsData = @json($monthsSeries);
    const cashflowEl = document.getElementById('cashflowChart');
    if (cashflowEl) {
        new Chart(cashflowEl, {
            type: 'bar',
            data: {
                labels: monthsData.map(d => d.label),
                datasets: [
                    { label: 'Pemasukan', data: monthsData.map(d => d.income), backgroundColor: '#10B981', borderRadius: 6 },
                    { label: 'Pengeluaran', data: monthsData.map(d => d.expense), backgroundColor: '#EF4444', borderRadius: 6 }
                ]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });
    }

    const catMap = @json($expenseByCategory);
    const categoryEl = document.getElementById('categoryChart');
    if (categoryEl && Object.keys(catMap).length > 0) {
        new Chart(categoryEl, {
            type: 'doughnut',
            data: {
                labels: Object.keys(catMap),
                datasets: [{
                    data: Object.values(catMap),
                    backgroundColor: ['#2563EB', '#0EA5E9', '#6366F1', '#F59E0B', '#EC4899', '#64748B']
                }]
            },
            options: { responsive: true }
        });
    }
</script>
@endpush
