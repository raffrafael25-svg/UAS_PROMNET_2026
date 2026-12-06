<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriStudio;
use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudioController extends Controller
{
    public function index(Request $request)
    {
        $studio = Studio::with('kategori')
            ->when($request->q, fn ($q, $cari) =>
                $q->where('nama_studio', 'like', "%{$cari}%")
                  ->orWhere('fasilitas', 'like', "%{$cari}%")
            )
            ->orderBy('nama_studio')
            ->paginate(10)
            ->withQueryString();

        return view('admin.studio.index', compact('studio'));
    }

    public function create()
    {
        $kategori = KategoriStudio::orderBy('nama_kategori')->get();
        return view('admin.studio.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_studio_id' => 'required|exists:kategori_studio,id',
            'nama_studio'        => 'required|string|max:150',
            'kapasitas'          => 'required|integer|min:1',
            'fasilitas'          => 'required|string',
            'harga_per_sesi'     => 'required|integer|min:10000',
            'stok_slot'          => 'required|integer|min:0',
            'gambar'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('studio', 'public');
        }

        Studio::create($data);

        return redirect()->route('admin.studio.index')
            ->with('success', 'Data studio berhasil ditambahkan.');
    }

    public function show(Studio $studio)
    {
        $studio->load('kategori');
        return view('admin.studio.show', compact('studio'));
    }

    public function edit(Studio $studio)
    {
        $kategori = KategoriStudio::orderBy('nama_kategori')->get();
        return view('admin.studio.edit', compact('studio', 'kategori'));
    }

    public function update(Request $request, Studio $studio)
    {
        $data = $request->validate([
            'kategori_studio_id' => 'required|exists:kategori_studio,id',
            'nama_studio'        => 'required|string|max:150',
            'kapasitas'          => 'required|integer|min:1',
            'fasilitas'          => 'required|string',
            'harga_per_sesi'     => 'required|integer|min:10000',
            'stok_slot'          => 'required|integer|min:0',
            'gambar'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($studio->gambar) {
                Storage::disk('public')->delete($studio->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('studio', 'public');
        }

        $studio->update($data);

        return redirect()->route('admin.studio.index')
            ->with('success', 'Data studio berhasil diperbarui.');
    }

    public function destroy(Studio $studio)
    {
        if ($studio->gambar) {
            Storage::disk('public')->delete($studio->gambar);
        }

        $studio->delete();

        return redirect()->route('admin.studio.index')
            ->with('success', 'Data studio berhasil dihapus.');
    }
}