<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\PesananService;
use DomainException;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function __construct(private PesananService $service) {}

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $pesanan = Pesanan::with(['user', 'pembayaran', 'riwayatStatus'])
            ->when($request->query('status'), fn ($w, $v) => $w->where('status', $v))
            ->when($request->query('jenis'), fn ($w, $v) => $w->where('jenis_pesanan', $v))
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('nama_penerima', 'like', "%{$q}%")->orWhere('id_pesanan', ltrim($q, '#GFT0'))
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%"))))
            ->latest('id_pesanan')->paginate(10)->withQueryString();

        return view('admin.pesanan.index', ['pesanan' => $pesanan, 'filter' => $request->only('status', 'jenis', 'q')]);
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['user', 'detailPesanan.produk', 'detailPesanan.opsiKemasan', 'detailPesanan.detailIsiCustom.opsiHadiah',
            'kartuUcapan', 'penawaran', 'pembayaran', 'pengiriman', 'riwayatStatus.user', 'kategoriEvent']);

        return view('admin.pesanan.show', ['pesanan' => $pesanan]);
    }

    public function batal(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate(['alasan' => ['required', 'string', 'max:500']]);

        return $this->jalankan(fn () => $this->service->batalkan($pesanan, $request->user(), $data['alasan'] ?? null), __('The order has been cancelled.'));
    }

    public function selesai(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate(['keterangan' => ['nullable', 'string', 'max:500']]);

        return $this->jalankan(fn () => $this->service->selesaikanManual($pesanan, $request->user(), $data['keterangan'] ?? null), __('The order has been completed manually.'));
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
