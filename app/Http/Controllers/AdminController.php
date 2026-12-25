<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\GroupProject;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::withCount(['semesters', 'documents', 'transactions'])
            ->latest()
            ->paginate(15);

        $stats = [
            'total_users' => User::count(),
            'premium_users' => User::where('role', 'premium')->count(),
            'documents_count' => Document::count(),
            'projects_count' => GroupProject::count(),
            'transactions_count' => Transaction::count(),
        ];

        return view('admin.index', compact('users', 'stats'));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:free,premium,admin'],
        ]);

        if ($request->user()->id === $user->id && $validated['role'] !== 'admin') {
            return back()->withErrors(['role' => 'Tidak bisa menurunkan role akun admin yang sedang dipakai.']);
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('success', "Role {$user->name} diubah menjadi {$validated['role']}.");
    }
}
