<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public const FOLDERS = [
        'khs' => 'KHS',
        'transcript' => 'Transkrip',
        'certificate' => 'Sertifikat',
        'assignment' => 'Tugas & Laporan',
        'admin' => 'Administrasi Kampus',
    ];

    public function index(Request $request)
    {
        $user = $request->user();
        $folder = $request->input('folder');
        $semesterId = $request->input('semester_id');
        $search = trim((string) $request->input('q', ''));

        $semesters = $user->semesters()->orderByDesc('is_active')->orderByDesc('id')->get();

        $query = $user->documents()->with('semester:id,name')->latest();

        if ($folder && array_key_exists($folder, self::FOLDERS)) {
            $query->where('folder', $folder);
        }

        if ($semesterId) {
            $query->where('semester_id', (int) $semesterId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('original_name', 'like', "%{$search}%");
            });
        }

        $documents = $query->get();
        $folders = self::FOLDERS;

        return view('documents.index', compact(
            'documents',
            'semesters',
            'folders',
            'folder',
            'semesterId',
            'search'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'folder' => ['required', 'in:' . implode(',', array_keys(self::FOLDERS))],
            'semester_id' => ['nullable', 'integer', 'exists:semesters,id'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'], // maks 10MB
        ]);

        $user = $request->user();

        if (! $user->isPremium() && $user->documents()->count() >= $user->documentQuota()) {
            return back()
                ->withErrors(['file' => 'Kuota dokumen paket Free (15 file) sudah penuh. Upgrade ke Premium untuk kapasitas lebih besar.'])
                ->withInput();
        }

        $semesterId = null;

        if (! empty($validated['semester_id'])) {
            $semester = $user->semesters()->whereKey($validated['semester_id'])->first();
            abort_unless($semester !== null, 403);
            $semesterId = $semester->id;
        }

        $uploaded = $request->file('file');
        $path = $uploaded->store("documents/user_{$user->id}", 'local');

        $user->documents()->create([
            'semester_id' => $semesterId,
            'title' => $validated['title'],
            'folder' => $validated['folder'],
            'file_path' => $path,
            'original_name' => $uploaded->getClientOriginalName(),
            'mime_type' => $uploaded->getMimeType(),
            'file_size' => $uploaded->getSize(),
        ]);

        return redirect()
            ->route('documents.index', ['folder' => $validated['folder']])
            ->with('success', 'Dokumen berhasil diunggah.');
    }

    public function download(Request $request, Document $document)
    {
        abort_unless($document->user_id === $request->user()->id, 403);
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function destroy(Request $request, Document $document)
    {
        abort_unless($document->user_id === $request->user()->id, 403);

        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('success', 'Dokumen dihapus.');
    }
}
