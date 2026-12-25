<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\PesananService;
use DomainException;
use Illuminate\Http\Request;

class ProduksiController extends Controller
{
    public function __construct(private PesananService $service) {}

    public function index()
    {
        $siap = Pesanan::with(['user', 'pembayaran'])->where('status', 'Disetujui')
            ->whereHas('pembayaran', fn ($q) => $q->where('status_pembayaran', 'Berhasil'))->latest('id_pesanan')->get();
        $menungguBayar = Pesanan::with(['user', 'pembayaran'])->where('status', 'Disetujui')
            ->where(fn ($q) => $q->whereDoesntHave('pembayaran')->orWhereHas('pembayaran', fn ($b) => $b->where('status_pembayaran', '!=', 'Berhasil')))
            ->latest('id_pesanan')->get();
        $proses = Pesanan::with('user')->where('status', 'Diproduksi')->latest('id_pesanan')->get();

        return view('admin.produksi.index', compact('siap', 'menungguBayar', 'proses'));
    }

    public function mulai(Request $request, Pesanan $pesanan)
    {
        return $this->jalankan(fn () => $this->service->mulaiProduksi($pesanan, $request->user()), __('Production started.'));
    }

    public function siap(Request $request, Pesanan $pesanan)
    {
        return $this->jalankan(fn () => $this->service->siapKirim($pesanan, $request->user()), __('The order is ready to ship.'));
    }

    private function jalankan(\Closure $aksi, string $sukses)
    {
        try {
            $aksi();
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $sukses);
    }
}
