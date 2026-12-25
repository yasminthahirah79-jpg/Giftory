<?php

namespace App\Http\Controllers;

use App\Models\KategoriEvent;
use App\Models\Produk;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'urut' => ['nullable', 'in:pilihan,termurah,termahal,terbaru'],
            'acara' => ['nullable', 'integer'],
        ]);

        $kategori = KategoriEvent::where('is_active', true)->orderBy('id_kategori')->get();
        $acara = isset($data['acara']) ? $kategori->firstWhere('id_kategori', (int) $data['acara']) : null;

        $produk = Produk::with('kategoriEvent')->where('is_active', true)
            ->when($acara, fn ($q) => $q->where('id_kategori', $acara->id_kategori))
            ->when($data['q'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w->where('nama_produk', 'like', "%{$v}%")
                ->orWhere('deskripsi', 'like', "%{$v}%")
                ->orWhereHas('kategoriEvent', fn ($k) => $k->where('nama_kategori', 'like', "%{$v}%"))))
            ->when($data['urut'] ?? 'pilihan', fn ($q, $v) => match ($v) {
                'termurah' => $q->orderBy('harga'),
                'termahal' => $q->orderByDesc('harga'),
                'terbaru' => $q->orderByDesc('id_produk'),
                default => $q->orderBy('id_produk'),
            })
            ->paginate(9)
            ->withQueryString();

        return view('katalog.index', ['produk' => $produk, 'kategori' => $kategori, 'acara' => $acara, 'q' => $data['q'] ?? '', 'urut' => $data['urut'] ?? 'pilihan']);
    }

    public function show(Produk $produk)
    {
        abort_unless($produk->is_active, 404);
        $produk->load('kategoriEvent');

        return view('katalog.show', [
            'produk' => $produk,
            'terkait' => Produk::with('kategoriEvent')->where('is_active', true)->where('id_produk', '!=', $produk->id_produk)->inRandomOrder()->take(3)->get(),
        ]);
    }
}
