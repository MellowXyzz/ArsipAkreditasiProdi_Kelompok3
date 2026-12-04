<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'documentCount' => Document::count(),
            'criteriaCount' => Criterion::count(),
            'adminCount' => User::where('is_admin', true)->count(),
            'recentDocuments' => Document::with('criterion')->latest()->take(6)->get(),
        ]);
    }

    public function index(Request $request): View
    {
        $documents = Document::with('criterion')
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('criterion_id'), fn ($query) => $query->where('criterion_id', $request->integer('criterion_id')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.documents.index', [
            'documents' => $documents,
            'criteria' => Criterion::orderBy('number')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.documents.form', [
            'document' => new Document,
            'criteria' => Criterion::orderBy('number')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->documentRules(true));
        $file = $validated['file'];
        unset($validated['file']);

        $path = $this->uploadDocumentFile($file);

        Document::create([
            ...$validated,
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'uploaded_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.documents.index')->with('status', 'Dokumen berhasil ditambahkan.');
    }

    public function edit(Document $dokumen): View
    {
        return view('admin.documents.form', [
            'document' => $dokumen,
            'criteria' => Criterion::orderBy('number')->get(),
        ]);
    }

    public function update(Request $request, Document $dokumen): RedirectResponse
    {
        $validated = $request->validate($this->documentRules());
        $file = $validated['file'] ?? null;
        unset($validated['file']);
        $oldPath = $dokumen->file_path;

        if ($file) {
            $validated['file_path'] = $this->uploadDocumentFile($file);
            $validated['file_size'] = $file->getSize();
        }

        $dokumen->update($validated);

        if ($file && ! Document::where('file_path', $oldPath)->exists()) {
            Storage::disk($this->activeDisk())->delete($oldPath);
        }

        return redirect()->route('admin.documents.index')->with('status', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(Document $dokumen): RedirectResponse
    {
        $path = $dokumen->file_path;
        $dokumen->delete();

        if (! Document::where('file_path', $path)->exists()) {
            Storage::disk($this->activeDisk())->delete($path);
        }

        return back()->with('status', 'Dokumen berhasil dihapus.');
    }

    private function activeDisk(): string
    {
        return config('filesystems.default'); // 'public' di lokal, 'supabase' di production
    }

    private function uploadDocumentFile(UploadedFile $file): string
    {
        return Storage::disk($this->activeDisk())->putFile('documents', $file, [
            'ContentType' => $file->getMimeType(),
            'ContentDisposition' => 'inline',
        ]);
    }

    private function documentRules(bool $fileRequired = false): array
    {
        return [
            'criterion_id' => ['required', 'integer', 'exists:criteria,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'type' => ['required', 'string', 'max:80'],
            'year' => ['required', 'integer', 'min:1900', 'max:2100'],
            'file' => [$fileRequired ? 'required' : 'nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx', 'extensions:pdf,doc,docx,xls,xlsx,ppt,pptx', 'max:20480'],
        ];
    }
}