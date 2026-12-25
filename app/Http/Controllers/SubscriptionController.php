<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $usage = [
            'documents_used' => $user->documents()->count(),
            'documents_quota' => $user->documentQuota(),
            'semesters_count' => $user->semesters()->count(),
            'projects_count' => $user->groupProjects()->count(),
        ];

        return view('billing.index', compact('user', 'usage'));
    }

    public function upgrade(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return back()->with('success', 'Akun admin sudah memiliki akses penuh.');
        }

        // Alur simulasi/konfirmasi upgrade (siap disambungkan ke payment gateway di tahap produksi)
        $user->update(['role' => 'premium']);

        return back()->with('success', 'Paket berhasil diaktifkan ke Premium.');
    }

    public function downgrade(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return back()->withErrors(['plan' => 'Role admin tidak dapat diturunkan.']);
        }

        $user->update(['role' => 'free']);

        return back()->with('success', 'Paket dikembalikan ke Free.');
    }
}
