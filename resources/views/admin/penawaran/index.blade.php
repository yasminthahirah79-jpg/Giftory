@extends('layouts.admin')
@section('title', __('Penawaran'))
@section('heading', __('Penawaran'))
@section('content')
@foreach([['Perlu disusun', $perlu, 'Susun penawaran'], ['Menunggu persetujuan customer', $menunggu, 'Lihat']] as [$jud, $list, $aksi])
<h3 style="font-size:1.6rem;margin:6px 0 14px">{{ __($jud) }} · {{ $list->count() }}</h3>
<div class="tbl-wrap" style="margin-bottom:30px"><table class="tbl"><thead><tr><th>{{ __('Kode') }}</th><th>{{ __('Pelanggan') }}</th><th>{{ __('Versi') }}</th><th>{{ __('Harga') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead><tbody>
@forelse($list as $p)@php($w = $p->penawaran_terakhir)<tr><td><b>{{ $p->kode }}</b></td><td>{{ $p->user->name }}</td><td>{{ $w ? 'v'.$w->versi : '—' }}</td><td>{{ $w ? \App\Support\Img::rupiah($w->harga_total) : '—' }}</td><td><x-badge :s="$p->status"/></td><td style="text-align:right"><a class="btn btn-line btn-sm" href="{{ $p->status==='Diajukan' ? route('admin.permintaan.show',$p) : route('admin.penawaran.create',$p) }}">{{ __($aksi) }}</a></td></tr>
@empty<tr><td colspan="6" style="text-align:center;padding:30px;color:var(--muted)">{{ __('Tidak ada data.') }}</td></tr>@endforelse</tbody></table></div>
@endforeach
@endsection
