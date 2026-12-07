<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriStudio;
use App\Models\Reservasi;
use App\Models\Studio;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudio     = Studio::count();
        $studioTersedia  = Studio::where('stok_slot', '>', 0)->count();
        $studioHabis     = Studio::where('stok_slot', 0)->count();
        $totalKategori   = KategoriStudio::count();
        $totalTransaksi  = Reservasi::count();
        $totalPendapatan = Reservasi::where('status', '!=', 'dibatalkan')->sum('total_harga');

        return view('admin.dashboard', compact(
            'totalStudio',
            'studioTersedia',
            'studioHabis',
            'totalKategori',
            'totalTransaksi',
            'totalPendapatan'
        ));
    }
}