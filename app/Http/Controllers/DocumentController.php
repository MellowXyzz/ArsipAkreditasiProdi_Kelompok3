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

public function file(Document $document)      // untuk pratinjau (iframe)
{
    return response()->file(Storage::disk('public')->path($document->file_path));
}

public function download(Document $document)
{
    $ext = pathinfo($document->file_path, PATHINFO_EXTENSION);
    return response()->download(
        Storage::disk('public')->path($document->file_path),
        Str::slug($document->title).'.'.$ext
    );
}
}
