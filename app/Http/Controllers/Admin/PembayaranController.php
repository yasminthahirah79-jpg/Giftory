<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Services\PesananService;
use DomainException;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function __construct(private PesananService $service) {}

    public function index(Request $request)
    {
        $status = $request->query('status', 'Menunggu Verifikasi');
        $bayar = Pembayaran::with('pesanan.user')
            ->when($status !== 'semua', fn ($q) => $q->where('status_pembayaran', $status))
            ->latest('id_pembayaran')->paginate(10)->withQueryString();

        return view('admin.pembayaran.index', compact('bayar', 'status'));
    }

    public function show(Pesanan $pesanan)
    {
        abort_unless($pesanan->pembayaran, 404);
        $pesanan->load(['user', 'pembayaran', 'detailPesanan.produk']);

        return view('admin.pembayaran.show', ['pesanan' => $pesanan]);
    }

    public function verifikasi(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'keputusan' => ['required', 'in:terima,tolak'],
            'catatan_verifikasi' => ['nullable', 'string', 'max:500', 'required_if:keputusan,tolak'],
        ]);

        try {
            $this->service->verifikasiPembayaran($pesanan, $request->user(), $data['keputusan'] === 'terima', $data['catatan_verifikasi'] ?? null);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.pembayaran.index')->with('success', $data['keputusan'] === 'terima' ? __('Payment verified. The order can enter production.') : __('Payment rejected. The customer can upload a new proof.'));
    }
}
