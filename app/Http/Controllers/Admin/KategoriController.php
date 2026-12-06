<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriStudio;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $kategori = KategoriStudio::withCount('studio')
            ->when($request->q, fn ($q, $cari) => $q->where('nama_kategori', 'like', "%{$cari}%"))
            ->orderBy('nama_kategori')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'deskripsi'     => 'nullable|string',
        ]);

        KategoriStudio::create($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori studio berhasil ditambahkan.');
    }

    public function edit(KategoriStudio $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriStudio $kategori)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'deskripsi'     => 'nullable|string',
        ]);

        $kategori->update($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori studio berhasil diperbarui.');
    }

    public function destroy(KategoriStudio $kategori)
    {
        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori studio berhasil dihapus.');
    }
}