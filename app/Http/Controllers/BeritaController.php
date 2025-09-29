<?php

namespace App\Http\Controllers;
use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index() : View
    {
        // get all berita
        $berita = Berita::latest()->paginate(10);

        //render view with berita
        return View('berita.index', compact('berita'));
    }
}
