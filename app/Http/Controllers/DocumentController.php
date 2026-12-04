<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    public function show(Document $document)
    {
        $document->load('criterion', 'uploader');
        $related = Document::where('criterion_id', $document->criterion_id)
            ->whereKeyNot($document->id)->latest()->take(5)->get();

        return view('documents.show', compact('document', 'related'));
    }

    public function file(Document $document) // untuk pratinjau (iframe)
{
    $disk = config('filesystems.default'); // 'public' di lokal, 'supabase' di production

    if ($disk === 'supabase') {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $supabaseStorage */
        $supabaseStorage = Storage::disk('supabase');
        $publicUrl = $supabaseStorage->url($document->file_path);
        $ext = strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION));

        // Render pratinjau Word, Excel, dan PowerPoint di dalam iframe
        if (in_array($ext, ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'])) {
            return redirect()->away(
                'https://view.officeapps.live.com/op/embed.aspx?src=' . urlencode($publicUrl)
            );
        }

        // PDF dan gambar ditampilkan langsung oleh browser
        return redirect()->away($publicUrl);
    }

    return response()->file(Storage::disk($disk)->path($document->file_path));
}

    public function download(Document $document)
    {
        $disk = config('filesystems.default');
        $ext = pathinfo($document->file_path, PATHINFO_EXTENSION);
        $filename = Str::slug($document->title) . '.' . $ext;

        /** @var \Illuminate\Filesystem\FilesystemAdapter $storage */
        $storage = Storage::disk($disk);

        return $storage->download($document->file_path, $filename);
    }
}