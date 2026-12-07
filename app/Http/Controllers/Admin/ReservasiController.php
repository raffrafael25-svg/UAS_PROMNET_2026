<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    public function index(Request $request)
    {
        $reservasi = Reservasi::with(['user', 'detail.studio'])
            ->when($request->q, fn ($q, $cari) =>
                $q->where('kode_booking', 'like', "%{$cari}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$cari}%"))
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reservasi.index', compact('reservasi'));
    }

    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        $request->validate([
            'status' => 'required|in:menunggu,dikonfirmasi,selesai,dibatalkan',
        ]);

        $reservasi->update(['status' => $request->status]);

        return redirect()->back()
            ->with('success', 'Status reservasi ' . $reservasi->kode_booking . ' berhasil diperbarui.');
    }
}