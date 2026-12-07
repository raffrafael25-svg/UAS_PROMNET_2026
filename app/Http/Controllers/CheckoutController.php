<?php

namespace App\Http\Controllers;

use App\Models\DetailReservasi;
use App\Models\Promo;
use App\Models\Reservasi;
use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $keranjang = session()->get('keranjang', []);
        if (empty($keranjang)) {
            return redirect()->route('user.katalog-studio')
                ->with('error', 'Keranjang reservasi masih kosong.');
        }

        $subtotal = collect($keranjang)->sum(fn ($item) => $item['harga'] * $item['qty']);
        $promoList = Promo::where('aktif', true)->get();

        return view('user.checkout', compact('keranjang', 'subtotal', 'promoList'));
    }

    public function proses(Request $request)
    {
        $keranjang = session()->get('keranjang', []);
        if (empty($keranjang)) {
            return redirect()->route('user.katalog-studio')
                ->with('error', 'Keranjang reservasi masih kosong.');
        }

        $request->validate([
            'tanggal_booking' => 'required|date|after_or_equal:today',
            'jam_mulai'       => 'required|string|max:20',
            'catatan'         => 'nullable|string|max:500',
            'kode_promo'      => 'nullable|string|max:50',
        ]);

        try {
            DB::transaction(function () use ($request, $keranjang) {
                $subtotalSemua = 0;

                // 1. Kunci & cek stok real-time di database sebelum transaksi disimpan
                foreach ($keranjang as $item) {
                    $studio = Studio::lockForUpdate()->findOrFail($item['studio_id']);
                    if ($studio->stok_slot < $item['qty']) {
                        throw new \Exception("Kuota slot {$studio->nama_studio} tidak mencukupi (tersisa {$studio->stok_slot} slot).");
                    }
                    $subtotalSemua += $studio->harga_per_sesi * $item['qty'];
                }

                // 2. Hitung potongan diskon jika kode promo valid dan aktif
                $diskon = 0;
                $kodeDipakai = null;
                if ($request->filled('kode_promo')) {
                    $promo = Promo::where('kode_promo', strtoupper($request->kode_promo))
                        ->where('aktif', true)
                        ->first();
                    if ($promo) {
                        $diskon = (int) round($subtotalSemua * ($promo->diskon_persen / 100));
                        $kodeDipakai = $promo->kode_promo;
                    }
                }

                // 3. Simpan header transaksi ke tabel reservasi
                $reservasi = Reservasi::create([
                    'kode_booking'    => 'SW-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                    'user_id'         => Auth::id(),
                    'tanggal_booking' => $request->tanggal_booking,
                    'jam_mulai'       => $request->jam_mulai,
                    'catatan'         => $request->catatan,
                    'kode_promo'      => $kodeDipakai,
                    'diskon'          => $diskon,
                    'total_harga'     => max(0, $subtotalSemua - $diskon),
                    'status'          => 'menunggu',
                ]);

                // 4. Simpan detail item & KURANGI STOK SLOT di database
                foreach ($keranjang as $item) {
                    $studio = Studio::findOrFail($item['studio_id']);

                    DetailReservasi::create([
                        'reservasi_id' => $reservasi->id,
                        'studio_id'    => $studio->id,
                        'jumlah_sesi'  => $item['qty'],
                        'harga_satuan' => $studio->harga_per_sesi,
                        'subtotal'     => $studio->harga_per_sesi * $item['qty'],
                    ]);

                    // Stok slot berkurang otomatis di tabel studio
                    $studio->decrement('stok_slot', $item['qty']);
                }
            });
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        // 5. Kosongkan session keranjang setelah checkout berhasil
        session()->forget('keranjang');

        return redirect()->route('user.reservasi')
            ->with('success', 'Checkout berhasil! Reservasi tercatat dan stok slot studio telah berkurang.');
    }

    public function riwayat()
    {
        $reservasi = Reservasi::with('detail.studio')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.reservasi', compact('reservasi'));
    }
}