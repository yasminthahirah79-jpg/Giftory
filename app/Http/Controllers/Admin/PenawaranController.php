<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\PesananService;
use DomainException;
use Illuminate\Http\Request;

/** Menu "Penawaran": daftar permintaan yang perlu/menunggu penawaran + form menyusun penawaran versi baru. */
class PenawaranController extends Controller
{
    public function __construct(private PesananService $service) {}

    public function index()
    {
        return view('admin.penawaran.index', [
            'perlu' => Pesanan::with(['user', 'penawaran'])->where('jenis_pesanan', 'custom')->whereIn('status', ['Diajukan', 'Ditinjau'])->latest('id_pesanan')->get(),
            'menunggu' => Pesanan::with(['user', 'penawaran'])->where('status', 'Menunggu Persetujuan')->latest('id_pesanan')->get(),
        ]);
    }

    public function create(Pesanan $pesanan)
    {
        abort_unless($pesanan->jenis_pesanan === 'custom', 404);
        $pesanan->load(['user', 'penawaran', 'detailPesanan.opsiKemasan', 'detailPesanan.detailIsiCustom.opsiHadiah', 'riwayatStatus.user']);

        return view('admin.penawaran.create', ['pesanan' => $pesanan]);
    }

    public function store(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'harga_total' => ['required', 'numeric', 'min:1', 'max:999999999'],
            'estimasi_selesai' => ['required', 'date', 'after_or_equal:today'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $p = $this->service->kirimPenawaran($pesanan, $request->user(), (float) $data['harga_total'], $data['catatan_admin'] ?? null, $data['estimasi_selesai']);
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.penawaran.index')->with('success', __('Quotation version :v has been sent to the customer.', ['v' => $p->versi]));
    }
}
