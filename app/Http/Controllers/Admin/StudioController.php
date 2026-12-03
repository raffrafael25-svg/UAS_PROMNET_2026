<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Studio;

class StudioController extends Controller
{
    public function index()
    {
        $studio = Studio::with('kategori')->orderBy('nama_studio')->get();

        return view('admin.data-studio', compact('studio'));
    }
}