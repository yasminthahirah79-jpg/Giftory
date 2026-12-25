@extends('layouts.admin')
@section('title', $pesanan->kode)
@section('heading', __('Permintaan').' '.$pesanan->kode)
@section('content')
<x-status-trio :p="$pesanan"/>
<div class="two-col" style="margin-top:26px"><div>@include('admin._isi')</div>
<aside><div class="panel-box"><h3>{{ __('Tindakan') }}</h3>
    @if($pesanan->status === 'Diajukan')
        <p style="color:var(--muted);margin:8px 0 16px">{{ __('Mulai tinjau permintaan, lalu susun penawaran harga.') }}</p>
        <form method="POST" action="{{ route('admin.permintaan.tinjau',$pesanan) }}">@csrf<button class="btn btn-primary btn-block">{{ __('Mulai tinjau & buat penawaran') }}</button></form>
    @elseif($pesanan->status === 'Ditinjau')
        <p style="color:var(--muted);margin:8px 0 16px">{{ __('Permintaan sedang ditinjau atau customer meminta revisi.') }}</p>
        <a class="btn btn-primary btn-block" href="{{ route('admin.penawaran.create',$pesanan) }}">{{ __('Susun penawaran') }}</a>
    @else<p style="color:var(--muted);margin-top:8px">{{ __('Tidak ada tindakan penawaran pada status ini.') }}</p>@endif
    <a class="btn btn-ghost btn-block" style="margin-top:12px" href="{{ route('admin.pesanan.show',$pesanan) }}">{{ __('Detail pesanan lengkap') }}</a>
</div>
@if($pesanan->penawaran->count())<div class="panel-box"><h3>{{ __('Riwayat penawaran') }}</h3>@foreach($pesanan->penawaran->sortByDesc('versi') as $w)<div class="quote-card {{ $loop->first?'cur':'' }}" style="margin-top:12px"><b>v{{ $w->versi }}</b> · @rp($w->harga_total)@if($w->catatan_customer)<p style="color:var(--muted);font-size:.86rem;margin-top:6px">{{ __('Customer') }}: {{ $w->catatan_customer }}</p>@endif</div>@endforeach</div>@endif
</aside></div>
@endsection
