<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use App\Models\Document;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
{
    return view('home', [
        'criteria'  => Criterion::withCount('documents')->orderBy('number')->get(),
        'documentCount' => Document::count(),
    ]);
}
}
