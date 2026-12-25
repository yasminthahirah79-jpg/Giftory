<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Services\PesananService;
use DomainException;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private PesananService $service) {}

    public function store(Request $request, Pesanan $pesanan)
    {
        $this->authorize('kelola', $pesanan);
        $data = $request->validate([
            'metode_pembayaran' => ['required', 'in:transfer,qris'],
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'nama_pengirim' => ['required', 'string', 'max:255'],
            'waktu_pembayaran' => ['nullable', 'date'],
        ]);

        try {
            $this->service->kirimBukti($pesanan, $request->user(), $data['metode_pembayaran'], $request->file('bukti'), $data['nama_pengirim'], $data['waktu_pembayaran'] ?? null);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Payment proof uploaded. We will verify it shortly.'));
    }
}
