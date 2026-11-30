<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Criterion;

class CriterionController extends Controller
{
    public function index()
{
    return view('criteria.index', [
        'criteria' => Criterion::withCount('documents')->orderBy('number')->get(),
    ]);
}

public function show(Request $request, Criterion $criterion)
{
    $documents = $criterion->documents()
        ->when($request->q,    fn ($q, $v) => $q->where('title', 'like', "%{$v}%"))
        ->when($request->type, fn ($q, $v) => $q->where('type', $v))
        ->when($request->year, fn ($q, $v) => $q->where('year', $v))
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('criteria.show', [
        'criterion' => $criterion,
        'documents' => $documents,
        'types'     => $criterion->documents()->distinct()->orderBy('type')->pluck('type'),
        'years'     => $criterion->documents()->distinct()->orderByDesc('year')->pluck('year'),
    ]);
}
}
