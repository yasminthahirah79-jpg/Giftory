@extends('layouts.admin')
@section('title', __('Verifikasi pembayaran'))
@section('heading', __('Verifikasi pembayaran'))
@section('content')
<div class="tabs-nav">@foreach(['Menunggu Verifikasi','Berhasil','Ditolak'] as $k)<a class="{{ $status===$k?'on':'' }}" href="{{ route('admin.pembayaran.index',['status'=>$k]) }}">{{ __($k) }}</a>@endforeach<a class="{{ $status==='semua'?'on':'' }}" href="{{ route('admin.pembayaran.index',['status'=>'semua']) }}">{{ __('Semua') }}</a></div>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>{{ __('Kode') }}</th><th>{{ __('Pelanggan') }}</th><th>{{ __('Metode') }}</th><th>{{ __('Jumlah') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead><tbody>
@forelse($bayar as $b)<tr><td><b>{{ $b->pesanan->kode }}</b></td><td>{{ $b->pesanan->user->name }}</td><td>{{ strtoupper($b->metode_pembayaran) }}</td><td>@rp($b->jumlah)</td><td><x-badge :s="$b->status_pembayaran"/></td><td style="text-align:right"><a class="btn btn-line btn-sm" href="{{ route('admin.pembayaran.show',$b->pesanan) }}">{{ __('Periksa') }}</a></td></tr>
@empty<tr><td colspan="6" style="text-align:center;padding:40px;color:var(--muted)">{{ __('Tidak ada pembayaran pada status ini.') }}</td></tr>@endforelse</tbody></table></div>
{{ $bayar->links() }}
@endsection
