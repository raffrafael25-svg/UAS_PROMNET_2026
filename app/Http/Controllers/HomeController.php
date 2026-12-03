<?php

namespace App\Http\Controllers;

use App\Models\Studio;

class HomeController extends Controller
{
    public function beranda()
    {
        $studioUnggulan = Studio::with('kategori')
            ->where('stok_slot', '>', 0)
            ->take(3)
            ->get();

        return view('user.home', compact('studioUnggulan'));
    }

    public function katalogStudio()
    {
        // Eager loading with('kategori') untuk mencegah masalah N+1
        $studio = Studio::with('kategori')->latest()->get();

        return view('user.studio.katalog', compact('studio'));
    }
}