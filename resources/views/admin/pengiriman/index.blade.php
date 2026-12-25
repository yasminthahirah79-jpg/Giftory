@extends('layouts.admin')
@section('title', __('Pengiriman'))
@section('heading', __('Pengiriman'))
@section('content')
<h3 style="font-size:1.6rem;margin:6px 0 14px">{{ __('Siap dikirim') }} · {{ $siap->count() }}</h3>
@forelse($siap as $p)
<form method="POST" action="{{ route('admin.pengiriman.kirim',$p) }}" class="panel-box" style="margin-bottom:16px">@csrf
    <div class="actions-bar" style="justify-content:space-between"><div><b>{{ $p->kode }}</b> · {{ $p->nama_penerima }}<br><small style="color:var(--muted)">{{ $p->alamat_pengiriman }}</small></div></div>
    <div class="row2" style="margin-top:16px;grid-template-columns:1fr 1fr 1fr auto;align-items:end">
        <div class="field" style="margin:0"><label>{{ __('Kurir') }}</label><input name="kurir" required placeholder="JNE / J&T / SiCepat"></div>
        <div class="field" style="margin:0"><label>{{ __('No. resi') }}</label><input name="no_resi" required></div>
        <div class="field" style="margin:0"><label>{{ __('Tanggal kirim') }}</label><input type="date" name="tanggal_kirim" value="{{ now()->toDateString() }}"></div>
        <button class="btn btn-primary">{{ __('Kirim pesanan') }}</button></div>
</form>
@empty<x-empty icon="truck" :title="__('Tidak ada pesanan siap kirim')"/>@endforelse
<h3 style="font-size:1.6rem;margin:30px 0 14px">{{ __('Sedang dikirim') }} · {{ $dikirim->count() }}</h3>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>{{ __('Kode') }}</th><th>{{ __('Penerima') }}</th><th>{{ __('Kurir') }}</th><th>{{ __('Resi') }}</th><th></th></tr></thead><tbody>
@forelse($dikirim as $p)<tr><td><b>{{ $p->kode }}</b></td><td>{{ $p->nama_penerima }}</td><td>{{ $p->pengiriman?->kurir }}</td><td>{{ $p->pengiriman?->no_resi }}</td><td style="text-align:right"><a class="btn btn-line btn-sm" href="{{ route('admin.pesanan.show',$p) }}">{{ __('Detail') }}</a></td></tr>
@empty<tr><td colspan="5" style="text-align:center;padding:30px;color:var(--muted)">{{ __('Tidak ada data.') }}</td></tr>@endforelse</tbody></table></div>
@endsection
