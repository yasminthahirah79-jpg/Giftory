<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\PesananService;
use DomainException;
use Illuminate\Http\Request;

/** Permintaan custom hampers: tinjau, lalu buat atau revisi penawaran harga. */
class PermintaanController extends Controller
{
    public function __construct(private PesananService $service) {}

    public function index(Request $request)
    {
        $status = $request->query('status', 'Diajukan');
        $hitung = [
            'Diajukan' => Pesanan::where('jenis_pesanan', 'custom')->where('status', 'Diajukan')->count(),
            'Ditinjau' => Pesanan::where('jenis_pesanan', 'custom')->where('status', 'Ditinjau')->count(),
            'Menunggu Persetujuan' => Pesanan::where('jenis_pesanan', 'custom')->where('status', 'Menunggu Persetujuan')->count(),
        ];
        $pesanan = Pesanan::with(['user', 'kategoriEvent', 'detailPesanan'])->where('jenis_pesanan', 'custom')
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->latest('id_pesanan')->paginate(10)->withQueryString();

        return view('admin.permintaan.index', compact('pesanan', 'status', 'hitung'));
    }

    public function show(Pesanan $pesanan)
    {
        abort_unless($pesanan->jenis_pesanan === 'custom', 404);
        $pesanan->load(['user', 'kategoriEvent', 'kartuUcapan', 'penawaran', 'pembayaran', 'detailPesanan.opsiKemasan', 'detailPesanan.detailIsiCustom.opsiHadiah']);

        return view('admin.permintaan.show', ['pesanan' => $pesanan]);
    }

    /** "Mulai tinjau & buat penawaran": Diajukan → Ditinjau, lalu ke halaman menyusun penawaran. */
    public function tinjau(Request $request, Pesanan $pesanan)
    {
        try {
            if ($pesanan->status === 'Diajukan') {
                $this->service->tinjau($pesanan, $request->user());
            }
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.penawaran.create', $pesanan)->with('success', __('The request is now under review.'));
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
