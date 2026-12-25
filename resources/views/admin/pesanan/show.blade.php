@extends('layouts.admin')
@section('title', $pesanan->kode)
@section('heading', __('Pesanan').' '.$pesanan->kode)
@section('content')
@php($s = $pesanan->status)
<x-status-trio :p="$pesanan"/>
<div class="two-col" style="margin-top:26px"><div>@include('admin._isi')
    <div class="panel-box"><h3>{{ __('Riwayat status') }}</h3><ul class="timeline" style="margin-top:14px">@foreach($pesanan->riwayatStatus->sortByDesc('id') as $r)<li><b>{{ __($r->status) }}</b><small>{{ __(ucfirst($r->jenis_status)) }} · {{ $r->created_at?->translatedFormat('d M Y, H:i') }}@if($r->user) · {{ $r->user->name }}@endif</small>@if($r->keterangan)<p>{{ $r->keterangan }}</p>@endif</li>@endforeach</ul></div>
</div>
<aside>
    <div class="panel-box"><h3>{{ __('Ringkasan') }}</h3><dl class="kv" style="margin-top:12px"><dt>{{ __('Harga final') }}</dt><dd>{{ $pesanan->harga_final ? \App\Support\Img::rupiah($pesanan->harga_final) : '—' }}</dd>
        @if($pesanan->pembayaran)<dt>{{ __('Bukti') }}</dt><dd><a class="link" href="{{ route('admin.pembayaran.show',$pesanan) }}">{{ __('Periksa pembayaran') }}</a></dd>@endif
        @if($pesanan->pengiriman)<dt>{{ __('Resi') }}</dt><dd>{{ $pesanan->pengiriman->kurir }} · {{ $pesanan->pengiriman->no_resi }}</dd>@endif</dl></div>
    @if($s === 'Dikirim')<div class="panel-box"><h3>{{ __('Penyelesaian manual') }}</h3><p style="color:var(--muted);font-size:.88rem;margin:8px 0 14px">{{ __('Gunakan bila customer tidak mengonfirmasi penerimaan.') }}</p>
        <form method="POST" action="{{ route('admin.pesanan.selesai',$pesanan) }}" data-confirm="{{ __('Selesaikan pesanan secara manual?') }}" data-confirm-ok="{{ __('Selesaikan') }}" data-reason-name="keterangan" data-reason-label="{{ __('Keterangan (opsional)') }}">@csrf<button class="btn btn-emerald btn-block">{{ __('Selesaikan pesanan') }}</button></form></div>@endif
    @if(in_array($s, \App\Services\PesananService::BISA_BATAL_ADMIN, true))<div class="panel-box"><h3>{{ __('Batalkan pesanan') }}</h3>
        <form method="POST" action="{{ route('admin.pesanan.batal',$pesanan) }}" style="margin-top:12px" data-confirm="{{ __('Batalkan pesanan ini?') }}" data-confirm-ok="{{ __('Ya, batalkan') }}" data-reason-name="alasan" data-reason-required="1" data-reason-label="{{ __('Alasan pembatalan') }}">@csrf<button class="btn btn-danger btn-block">{{ __('Batalkan pesanan') }}</button></form></div>
    @elseif(! in_array($s, ['Selesai','Dibatalkan']))<p class="pill-note">{{ __('Pembatalan tidak tersedia setelah produksi dimulai.') }}</p>@endif
</aside></div>
@endsection
