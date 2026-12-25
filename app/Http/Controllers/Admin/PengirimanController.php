<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\PesananService;
use DomainException;
use Illuminate\Http\Request;

class PengirimanController extends Controller
{
    public function __construct(private PesananService $service) {}

    public function index()
    {
        return view('admin.pengiriman.index', [
            'siap' => Pesanan::with('user')->where('status', 'Siap Dikirim')->latest('id_pesanan')->get(),
            'dikirim' => Pesanan::with(['user', 'pengiriman'])->where('status', 'Dikirim')->latest('id_pesanan')->get(),
        ]);
    }

    public function kirim(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'kurir' => ['required', 'string', 'max:100'],
            'no_resi' => ['required', 'string', 'max:100'],
            'tanggal_kirim' => ['nullable', 'date'],
        ]);

        try {
            $this->service->kirim($pesanan, $request->user(), $data['kurir'], $data['no_resi'], $data['tanggal_kirim'] ?? null);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('The order has been shipped.'));
    }
}
