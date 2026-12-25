@extends('layouts.admin')
@section('title', __('Periksa pembayaran'))
@section('heading', __('Periksa pembayaran').' · '.$pesanan->kode)
@section('content')
@php($b = $pesanan->pembayaran)
<div class="two-col"><div class="panel-box"><h3>{{ __('Bukti pembayaran') }}</h3><br>
@if($b->bukti_pembayaran)
    @if(\Illuminate\Support\Str::endsWith(strtolower($b->bukti_pembayaran), '.pdf'))<a class="btn btn-line" target="_blank" href="{{ route('pembayaran.bukti',$pesanan) }}"><x-icon n="file"/> {{ __('Buka PDF bukti') }}</a>
    @else<div class="proof"><a href="{{ route('pembayaran.bukti',$pesanan) }}" target="_blank"><img src="{{ route('pembayaran.bukti',$pesanan) }}" alt="{{ __('Bukti pembayaran') }}"></a></div>@endif
@else<p style="color:var(--muted)">{{ __('Belum ada bukti diunggah.') }}</p>@endif
</div>
<aside><div class="panel-box"><h3>{{ __('Detail tagihan') }}</h3>
    <dl class="kv" style="margin-top:12px"><dt>{{ __('Pelanggan') }}</dt><dd>{{ $pesanan->user->name }}</dd><dt>{{ __('Metode') }}</dt><dd>{{ strtoupper($b->metode_pembayaran) }}</dd><dt>{{ __('Tagihan') }}</dt><dd><b>@rp($pesanan->harga_final)</b></dd><dt>{{ __('Dibayar') }}</dt><dd>@rp($b->jumlah)</dd><dt>{{ __('Pengirim') }}</dt><dd>{{ $b->nama_pengirim ?: '—' }}</dd><dt>{{ __('Status') }}</dt><dd><x-badge :s="$b->status_pembayaran"/></dd>@if($b->catatan_verifikasi)<dt>{{ __('Catatan') }}</dt><dd>{{ $b->catatan_verifikasi }}</dd>@endif</dl></div>
@if($b->status_pembayaran === 'Menunggu Verifikasi')
<div class="panel-box"><h3>{{ __('Keputusan') }}</h3><div class="actions-bar" style="margin-top:14px">
    <form method="POST" action="{{ route('admin.pembayaran.verifikasi',$pesanan) }}" data-confirm="{{ __('Terima pembayaran ini?') }}" data-confirm-text="{{ __('Pesanan dapat masuk produksi.') }}" data-confirm-ok="{{ __('Terima') }}">@csrf<input type="hidden" name="keputusan" value="terima"><button class="btn btn-emerald">{{ __('Terima pembayaran') }}</button></form>
    <form method="POST" action="{{ route('admin.pembayaran.verifikasi',$pesanan) }}" data-confirm="{{ __('Tolak bukti pembayaran?') }}" data-confirm-ok="{{ __('Tolak') }}" data-reason-name="catatan_verifikasi" data-reason-required="1" data-reason-label="{{ __('Alasan penolakan') }}">@csrf<input type="hidden" name="keputusan" value="tolak"><button class="btn btn-danger">{{ __('Tolak') }}</button></form></div></div>
@endif
</aside></div>
@endsection
