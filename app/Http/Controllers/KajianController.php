<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Video;

class KajianController extends Controller
{
    public function index()
    {
        $artikels = Artikel::latest()->take(6)->get();
        $videos = Video::latest()->take(4)->get();

        return view('layouts.app', compact('artikels', 'videos'));
    }
}
