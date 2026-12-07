<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index(Request $request)
    {
        $promo = Promo::when($request->q, fn ($q, $cari) =>
                $q->where('kode_promo', 'like', "%{$cari}%")
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.promo.index', compact('promo'));
    }

    public function create()
    {
        return view('admin.promo.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_promo'    => 'required|string|max:50|unique:promo,kode_promo',
            'diskon_persen' => 'required|integer|min:1|max:90',
        ]);

        $data['kode_promo'] = strtoupper($data['kode_promo']);
        $data['aktif']      = $request->has('aktif');

        Promo::create($data);

        return redirect()->route('admin.promo.index')
            ->with('success', 'Kode promo berhasil ditambahkan.');
    }

    public function edit(Promo $promo)
    {
        return view('admin.promo.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo)
    {
        $data = $request->validate([
            'kode_promo'    => 'required|string|max:50|unique:promo,kode_promo,' . $promo->id,
            'diskon_persen' => 'required|integer|min:1|max:90',
        ]);

        $data['kode_promo'] = strtoupper($data['kode_promo']);
        $data['aktif']      = $request->has('aktif');

        $promo->update($data);

        return redirect()->route('admin.promo.index')
            ->with('success', 'Kode promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo)
    {
        $promo->delete();

        return redirect()->route('admin.promo.index')
            ->with('success', 'Kode promo berhasil dihapus.');
    }
}