<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $aktif = Pesanan::whereNotIn('status', ['Selesai', 'Dibatalkan']);

        // Aktivitas 7 hari terakhir (Sen–Min pada minggu berjalan)
        $awal = now()->startOfWeek();
        $minggu = collect(range(0, 6))->map(function ($i) use ($awal) {
            $d = $awal->copy()->addDays($i);

            return ['label' => $d->translatedFormat('D'), 'total' => Pesanan::whereDate('tanggal_pesanan', $d->toDateString())->count(), 'hariIni' => $d->isToday()];
        });

        $mendekati = Pesanan::where('jenis_pesanan', 'custom')->whereIn('status', ['Diajukan', 'Ditinjau'])
            ->whereNotNull('tanggal_dibutuhkan')->whereDate('tanggal_dibutuhkan', '<=', now()->addDays(7)->toDateString())->count();

        return view('admin.dashboard', [
            'kartu' => [
                'aktif' => (clone $aktif)->count(),
                'baruMinggu' => Pesanan::whereDate('tanggal_pesanan', '>=', $awal->toDateString())->count(),
                'ditinjau' => Pesanan::where('jenis_pesanan', 'custom')->where('status', 'Diajukan')->count(),
                'verifikasi' => Pembayaran::where('status_pembayaran', 'Menunggu Verifikasi')->count(),
                'siapKirim' => Pesanan::where('status', 'Siap Dikirim')->count(),
                'pendapatan' => (float) Pembayaran::where('status_pembayaran', 'Berhasil')->sum('jumlah'),
                'customer' => User::where('role', 'customer')->count(),
                'produk' => Produk::where('is_active', true)->count(),
            ],
            'minggu' => $minggu,
            'mendekati' => $mendekati,
            'terbaru' => Pesanan::with(['user', 'pembayaran'])->latest('id_pesanan')->take(6)->get(),
        ]);
    }
}
