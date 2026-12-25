@extends('layouts.admin')
@section('title', __('Ringkasan'))
@section('heading', __('Selamat datang, :nama.', ['nama' => \Illuminate\Support\Str::before(auth()->user()->name, ' ')]))
@section('content')
<div class="stats">
    <div class="stat"><div class="l">{{ __('Pesanan aktif') }}</div><div class="v count" data-count="{{ $kartu['aktif'] }}">{{ $kartu['aktif'] }}</div><div class="s">{{ $kartu['baruMinggu'] }} {{ __('baru minggu ini') }}</div></div>
    <div class="stat em"><div class="l">{{ __('Perlu ditinjau') }}</div><div class="v count" data-count="{{ $kartu['ditinjau'] }}">{{ $kartu['ditinjau'] }}</div><div class="s">{{ __('Permintaan custom') }}</div></div>
    <div class="stat rg"><div class="l">{{ __('Menunggu verifikasi') }}</div><div class="v count" data-count="{{ $kartu['verifikasi'] }}">{{ $kartu['verifikasi'] }}</div><div class="s">{{ __('Bukti pembayaran') }}</div></div>
    <div class="stat"><div class="l">{{ __('Siap dikirim') }}</div><div class="v count" data-count="{{ $kartu['siapKirim'] }}">{{ $kartu['siapKirim'] }}</div><div class="s">{{ __('Menunggu kurir') }}</div></div>
</div>
<div class="two-col" style="grid-template-columns:minmax(0,1.4fr) minmax(0,1fr)">
    <div class="panel-box"><p class="eyebrow">{{ __('AKTIVITAS MINGGU INI') }}</p><h3>{{ __('Pesanan per hari') }}</h3>
        @php($mx = max(1, $minggu->max('total')))
        <div class="bars">@foreach($minggu as $m)<div><b>{{ $m['total'] }}</b><i style="height:{{ max(3, $m['total'] / $mx * 100) }}%;{{ $m['hariIni'] ? 'opacity:1' : 'opacity:.72' }}"></i><span>{{ $m['label'] }}</span></div>@endforeach</div>
        <div class="sum-line total" style="margin-top:16px"><span style="font-size:1rem;font-family:var(--font-b);color:var(--muted)">{{ __('Pendapatan terverifikasi') }}</span><span>@rp($kartu['pendapatan'])</span></div>
    </div>
    <div class="panel-box"><p class="eyebrow">{{ __('BUTUH PERHATIAN') }}</p><h3>{{ __('Segera tindak lanjuti') }}</h3>
        <ul class="timeline" style="margin-top:14px">
            <li><b>{{ $kartu['ditinjau'] }} {{ __('permintaan custom baru') }}</b><p><a class="link" href="{{ route('admin.permintaan.index') }}">{{ __('Buka permintaan') }}</a></p></li>
            <li><b>{{ $kartu['verifikasi'] }} {{ __('pembayaran menunggu verifikasi') }}</b><p><a class="link" href="{{ route('admin.pembayaran.index') }}">{{ __('Verifikasi sekarang') }}</a></p></li>
            <li><b>{{ $mendekati }} {{ __('permintaan dengan tenggat ≤ 7 hari') }}</b><p><a class="link" href="{{ route('admin.permintaan.index') }}">{{ __('Lihat') }}</a></p></li>
        </ul>
    </div>
</div>
<div class="panel-box" style="margin-top:22px"><p class="eyebrow">{{ __('TERBARU') }}</p><h3>{{ __('Pesanan terbaru') }}</h3>
<div class="tbl-wrap" style="margin-top:14px"><table class="tbl"><thead><tr><th>{{ __('Kode') }}</th><th>{{ __('Pelanggan') }}</th><th>{{ __('Jenis') }}</th><th>{{ __('Pesanan') }}</th><th>{{ __('Pembayaran') }}</th><th></th></tr></thead><tbody>
@forelse($terbaru as $p)<tr><td><b>{{ $p->kode }}</b></td><td>{{ $p->user->name }}</td><td>{{ $p->jenis_pesanan === 'custom' ? __('Custom') : __('Siap pakai') }}</td><td><x-badge :s="$p->status"/></td><td><x-badge :s="$p->status_bayar"/></td><td><a class="btn btn-line btn-sm" href="{{ route('admin.pesanan.show',$p) }}">{{ __('Detail') }}</a></td></tr>
@empty<tr><td colspan="6" style="text-align:center;color:var(--muted);padding:30px">{{ __('Belum ada pesanan.') }}</td></tr>@endforelse</tbody></table></div>
<p class="pill-note">{{ $kartu['customer'] }} {{ __('pelanggan') }} · {{ $kartu['produk'] }} {{ __('hampers aktif') }}</p></div>
@endsection
