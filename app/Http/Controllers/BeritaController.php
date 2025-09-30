<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\View\View;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index(): View
    {
        // get all berita
        $berita = Berita::latest()->paginate(4);

        //render view with berita
        return view('berita', compact('berita'));
    }
}
