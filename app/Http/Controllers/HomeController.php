<?php

namespace App\Http\Controllers;

use App\Models\KategoriEvent;
use App\Models\Produk;

class HomeController extends Controller
{
    public function __invoke()
    {
        // Empat perayaan unggulan seperti pada desain; sisanya dapat dilihat di halaman Perayaan.
        $unggulan = ['Idul Fitri', 'Birthday', 'Wedding', 'Corporate Gifts'];
        $kategori = KategoriEvent::where('is_active', true)->get();
        $pilihan = collect($unggulan)->map(fn ($n) => $kategori->firstWhere('nama_kategori', $n))->filter();
        if ($pilihan->count() < 4) {
            $pilihan = $kategori->take(4);
        }

        return view('home', [
            'kategori' => $pilihan->values(),
            'jumlahPerayaan' => $kategori->count(),
            'signature' => Produk::with('kategoriEvent')->where('is_active', true)->orderBy('id_produk')->take(3)->get(),
        ]);
    }
}
