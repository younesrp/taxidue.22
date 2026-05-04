<?php

namespace App\Http\Controllers\TaxiUno;

use App\Http\Controllers\Controller;
use App\Models\News;

class HomeController extends Controller
{
    public function index()
    {
        $news = News::where('active', true)->orderBy('created_at', 'desc')->get();
        return view('taxiuno.index', compact('news'));
    }
}
