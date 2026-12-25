<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Services\PesananService;
use DomainException;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function __construct(private PesananService $service) {}

    public function respond(Request $request, Pesanan $pesanan)
    {
        $this->authorize('kelola', $pesanan);
        $data = $request->validate([
            'aksi' => ['required', 'in:setuju,tolak,revisi'],
            'catatan_customer' => ['nullable', 'string', 'max:1000', 'required_if:aksi,revisi'],
        ]);

        try {
            $this->service->tanggapiPenawaran($pesanan, $request->user(), $data['aksi'], $data['catatan_customer'] ?? null);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        $pesan = match ($data['aksi']) {
            'setuju' => __('Quotation approved. You can now pay to continue.'),
            'tolak' => __('Quotation rejected. The request has been cancelled.'),
            'revisi' => __('Revision requested. Our team will send an updated quotation.'),
        };

        return back()->with('success', $pesan);
    }
}
