<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Transaction;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $month = $request->input('month', now()->format('Y-m'));

        $transactions = $user->transactions()
            ->where('transaction_date', 'like', $month . '%')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $totalIncome = (float) $transactions->where('type', 'income')->sum('amount');
        $totalExpense = (float) $transactions->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $budget = $user->budgets()->where('month', $month)->first();
        $budgetLimit = $budget ? (float) $budget->monthly_limit : 0.0;
        $savingsTarget = $budget ? (float) $budget->savings_target : 0.0;
        $budgetUsagePct = $budgetLimit > 0 ? min(100, round(($totalExpense / $budgetLimit) * 100, 1)) : 0;

        // Data grafik pengeluaran per kategori (Chart.js)
        $expenseByCategory = $transactions
            ->where('type', 'expense')
            ->groupBy('category')
            ->map(fn ($items) => (float) $items->sum('amount'));

        // Data grafik 6 bulan terakhir (pemasukan vs pengeluaran)
        $monthsSeries = collect(range(5, 0))->map(function ($i) use ($user) {
            $ym = now()->subMonths($i)->format('Y-m');
            $monthTx = $user->transactions()->where('transaction_date', 'like', $ym . '%')->get();

            return [
                'label' => now()->subMonths($i)->translatedFormat('M Y'),
                'income' => (float) $monthTx->where('type', 'income')->sum('amount'),
                'expense' => (float) $monthTx->where('type', 'expense')->sum('amount'),
            ];
        });

        return view('finance.index', compact(
            'month',
            'transactions',
            'totalIncome',
            'totalExpense',
            'balance',
            'budget',
            'budgetLimit',
            'savingsTarget',
            'budgetUsagePct',
            'expenseByCategory',
            'monthsSeries'
        ));
    }

    public function storeTransaction(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:income,expense'],
            'category' => ['required', 'string', 'max:60'],
            'amount' => ['required', 'numeric', 'min:100'],
            'transaction_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $request->user()->transactions()->create($validated);

        return redirect()
            ->route('finance.index', ['month' => substr($validated['transaction_date'], 0, 7)])
            ->with('success', 'Transaksi berhasil dicatat.');
    }

    public function destroyTransaction(Request $request, Transaction $transaction)
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);

        $month = $transaction->transaction_date->format('Y-m');
        $transaction->delete();

        return redirect()
            ->route('finance.index', ['month' => $month])
            ->with('success', 'Transaksi dihapus.');
    }

    public function upsertBudget(Request $request)
    {
        $validated = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
            'monthly_limit' => ['required', 'numeric', 'min:0'],
            'savings_target' => ['nullable', 'numeric', 'min:0'],
        ]);

        Budget::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'month' => $validated['month'],
            ],
            [
                'monthly_limit' => $validated['monthly_limit'],
                'savings_target' => $validated['savings_target'] ?? 0,
            ]
        );

        return redirect()
            ->route('finance.index', ['month' => $validated['month']])
            ->with('success', 'Anggaran & target tabungan disimpan.');
    }
}
