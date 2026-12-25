<?php

namespace App\Http\Controllers;

use App\Models\KategoriEvent;
use App\Models\OpsiHadiah;
use App\Models\OpsiKemasan;
use App\Services\PesananService;
use DomainException;
use Illuminate\Http\Request;

class CustomHamperController extends Controller
{
    public function __construct(private PesananService $service) {}

    /** Builder dapat dilihat siapa saja; mengirim permintaan memerlukan login Customer. */
    public function create(Request $request)
    {
        return view('custom.create', [
            'kemasan' => OpsiKemasan::where('is_active', true)->get(),
            'hadiah' => OpsiHadiah::where('is_active', true)->get(),
            'kategori' => KategoriEvent::where('is_active', true)->orderBy('id_kategori')->get(),
            'acaraDipilih' => $request->integer('acara') ?: null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_kemasan' => ['required', 'exists:opsi_kemasan,id_kemasan'],
            'isi' => ['required', 'array'],
            'isi.*' => ['nullable', 'integer', 'min:0', 'max:50'],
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

        $aktif = OpsiHadiah::where('is_active', true)->pluck('id_hadiah')->all();
        $isi = collect($data['isi'])->filter(fn ($q, $id) => (int) $q > 0 && in_array((int) $id, $aktif, true));
        if ($isi->isEmpty()) {
            return back()->withInput()->withErrors(['isi' => __('Choose at least one item for your hamper.')]);
        }
        $data['isi'] = $isi->all();

        try {
            $pesanan = $this->service->buatCustom($request->user(), $data);
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('pesanan.show', $pesanan)->with('success', __('Your custom request has been sent. Our team will review it and send a quotation.'));
    }
}
