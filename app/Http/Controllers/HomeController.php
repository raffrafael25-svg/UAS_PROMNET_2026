<?php

namespace App\Http\Controllers;

use App\Models\KategoriStudio;
use App\Models\Studio;
use Illuminate\Http\Request;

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

    public function katalogStudio(Request $request)
    {
        $kategoriList = KategoriStudio::orderBy('nama_kategori')->get();

        $studio = Studio::with('kategori')
            ->when($request->q, fn ($q, $cari) =>
                $q->where('nama_studio', 'like', "%{$cari}%")
                  ->orWhere('fasilitas', 'like', "%{$cari}%")
            )
            ->when($request->kategori, fn ($q, $katId) =>
                $q->where('kategori_studio_id', $katId)
            )
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('user.studio.katalog', compact('studio', 'kategoriList'));
    }
}