<?php

namespace App\Http\Controllers;

use App\Models\KategoriEvent;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Services\PesananService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function __construct(private PesananService $service) {}

    /** Form pemesanan hampers siap pakai. */
    public function createReady(Request $request, Produk $produk)
    {
        abort_unless($produk->is_active, 404);

        return view('pesanan.ready', [
            'produk' => $produk,
            'kategori' => KategoriEvent::where('is_active', true)->orderBy('id_kategori')->get(),
            'acaraDipilih' => $request->integer('acara') ?: $produk->id_kategori,
        ]);
    }

    public function storeReady(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:100'],
            'id_kategori' => ['nullable', 'exists:kategori_event,id_kategori'],
            'tanggal_dibutuhkan' => ['required', 'date', 'after_or_equal:today'],
            'nama_penerima' => ['required', 'string', 'max:255'],
            'no_telepon_penerima' => ['nullable', 'string', 'max:20'],
            'alamat_pengiriman' => ['required', 'string', 'max:1000'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'isi_ucapan' => ['nullable', 'string', 'max:500'],
            'kartu_nama_penerima' => ['nullable', 'string', 'max:255'],
            'nama_pengirim' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $pesanan = $this->service->buatReady($request->user(), $produk, $data);
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('pesanan.show', $pesanan)->with('success', __('Order placed. Please complete the payment to continue.'));
    }

    public function index(Request $request)
    {
        $tab = $request->query('tab', 'semua');
        $pesanan = Pesanan::with(['detailPesanan.produk', 'detailPesanan.detailIsiCustom', 'pembayaran', 'kategoriEvent', 'riwayatStatus'])
            ->where('user_id', $request->user()->id)
            ->when($tab === 'aktif', fn ($q) => $q->whereNotIn('status', ['Selesai', 'Dibatalkan']))
            ->when($tab === 'selesai', fn ($q) => $q->where('status', 'Selesai'))
            ->when($tab === 'dibatalkan', fn ($q) => $q->where('status', 'Dibatalkan'))
            ->latest('id_pesanan')
            ->paginate(8)
            ->withQueryString();

        return view('pesanan.index', ['pesanan' => $pesanan, 'tab' => $tab]);
    }

    public function show(Pesanan $pesanan)
    {
        $this->authorize('view', $pesanan);
        $pesanan->load(['detailPesanan.produk', 'detailPesanan.opsiKemasan', 'detailPesanan.detailIsiCustom.opsiHadiah',
            'kartuUcapan', 'penawaran', 'pembayaran', 'pengiriman', 'riwayatStatus', 'kategoriEvent']);

        return view('pesanan.show', ['pesanan' => $pesanan]);
    }

    /** Ubah detail permintaan custom (hanya saat Diajukan). */
    public function edit(Pesanan $pesanan)
    {
        $this->authorize('kelola', $pesanan);
        abort_unless($pesanan->jenis_pesanan === 'custom' && $pesanan->status === 'Diajukan', 403);
        $pesanan->load(['kartuUcapan', 'detailPesanan']);

        return view('pesanan.edit', ['pesanan' => $pesanan, 'kategori' => KategoriEvent::where('is_active', true)->orderBy('id_kategori')->get()]);
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $this->authorize('kelola', $pesanan);
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:100'],
            'id_kategori' => ['nullable', 'exists:kategori_event,id_kategori'],
            'tanggal_dibutuhkan' => ['required', 'date', 'after_or_equal:today'],
            'nama_penerima' => ['required', 'string', 'max:255'],
            'no_telepon_penerima' => ['nullable', 'string', 'max:20'],
            'alamat_pengiriman' => ['required', 'string', 'max:1000'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'isi_ucapan' => ['nullable', 'string', 'max:500'],
            'kartu_nama_penerima' => ['nullable', 'string', 'max:255'],
            'nama_pengirim' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $this->service->ubahDetailCustom($pesanan, $request->user(), $data);
        } catch (DomainException $e) {
            return redirect()->route('pesanan.show', $pesanan)->with('error', $e->getMessage());
        }

        return redirect()->route('pesanan.show', $pesanan)->with('success', __('Request details updated.'));
    }

    public function batal(Request $request, Pesanan $pesanan)
    {
        $this->authorize('kelola', $pesanan);
        $data = $request->validate(['alasan' => ['nullable', 'string', 'max:500']]);

        try {
            $this->service->batalkan($pesanan, $request->user(), $data['alasan'] ?? null);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Your order has been cancelled.'));
    }

    public function terima(Request $request, Pesanan $pesanan)
    {
        $this->authorize('kelola', $pesanan);

        try {
            $this->service->terima($pesanan, $request->user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Thank you! Your order is marked as received.'));
    }

    /** Bukti pembayaran disimpan privat; hanya pemilik pesanan dan Admin yang dapat melihatnya. */
    public function bukti(Pesanan $pesanan)
    {
        $this->authorize('view', $pesanan);
        $path = $pesanan->pembayaran?->bukti_pembayaran;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }
}
