<?php
// app/Http/Controllers/PaketController.php

namespace App\Http\Controllers;

use App\Models\PaketWisata;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = PaketWisata::with('hargaPaket')
            ->where('is_active', true)
            ->get();

        return view('paket.index', compact('pakets'));
    }

    public function show($slug)
    {
        $paket = PaketWisata::with('hargaPaket')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('paket.show', compact('paket'));
    }
}
