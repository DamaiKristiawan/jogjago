<?php

namespace App\Http\Controllers;

use App\Models\PaketWisata;

class HomeController extends Controller
{
    public function index()
    {
        $pakets = PaketWisata::with('hargaPaket')
                    ->where('is_active', true)
                    ->orderBy('created_at', 'asc')
                    ->get();

        return view('home.index', compact('pakets'));
    }
}