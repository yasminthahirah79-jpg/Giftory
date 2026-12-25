<?php

namespace App\Http\Controllers;

use App\Models\KategoriEvent;

class OccasionController extends Controller
{
    public function index()
    {
        return view('perayaan.index', ['kategori' => KategoriEvent::withCount(['produk' => fn ($q) => $q->where('is_active', true)])->where('is_active', true)->orderBy('id_kategori')->get()]);
    }
}
