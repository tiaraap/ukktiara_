<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakulikuler;
use App\Models\Eskul;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class EsktrakulikulerController extends Controller
{
    public function index(): View
    {
        // get all eskul
        $eskul = Eskul::all();

        //render view with eskul
        return view('ekstrakulikuler', compact('eskul'));
    }
}
