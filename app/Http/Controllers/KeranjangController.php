<?php

namespace App\Http\Controllers;

use App\Models\Studio;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = session()->get('keranjang', []);
        $total = collect($keranjang)->sum(fn ($item) => $item['harga'] * $item['qty']);

        return view('user.keranjang', compact('keranjang', 'total'));
    }

    public function tambah(Request $request, Studio $studio)
    {
        $request->validate([
            'qty' => 'nullable|integer|min:1',
        ]);

        $qtyTambah = (int) ($request->qty ?? 1);

        if ($studio->stok_slot < 1) {
            return redirect()->back()->with('error', 'Maaf, kuota slot studio ini sedang habis.');
        }

        $keranjang = session()->get('keranjang', []);
        $qtySekarang = isset($keranjang[$studio->id]) ? $keranjang[$studio->id]['qty'] : 0;

        if (($qtySekarang + $qtyTambah) > $studio->stok_slot) {
            return redirect()->back()->with('error', 'Jumlah sesi melebihi sisa kuota tersedia (' . $studio->stok_slot . ' slot).');
        }

        $keranjang[$studio->id] = [
            'studio_id'   => $studio->id,
            'nama_studio' => $studio->nama_studio,
            'harga'       => $studio->harga_per_sesi,
            'gambar_url'  => $studio->gambar_url,
            'stok_slot'   => $studio->stok_slot,
            'qty'         => $qtySekarang + $qtyTambah,
        ];

        session()->put('keranjang', $keranjang);

        return redirect()->route('keranjang.index')
            ->with('success', $studio->nama_studio . ' berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Studio $studio)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        if ($request->qty > $studio->stok_slot) {
            return redirect()->back()->with('error', 'Maksimal kuota tersedia: ' . $studio->stok_slot . ' slot.');
        }

        $keranjang = session()->get('keranjang', []);
        if (isset($keranjang[$studio->id])) {
            $keranjang[$studio->id]['qty'] = (int) $request->qty;
            session()->put('keranjang', $keranjang);
        }

        return redirect()->route('keranjang.index')
            ->with('success', 'Jumlah sesi berhasil diperbarui.');
    }

    public function hapus(Studio $studio)
    {
        $keranjang = session()->get('keranjang', []);
        unset($keranjang[$studio->id]);
        session()->put('keranjang', $keranjang);

        return redirect()->route('keranjang.index')
            ->with('success', 'Studio dihapus dari keranjang.');
    }
}