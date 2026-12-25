@extends('layouts.admin')
@section('title', __('Permintaan custom'))
@section('heading', __('Permintaan custom'))
@section('content')
<div class="tabs-nav">@foreach(['Diajukan'=>'Diajukan','Ditinjau'=>'Ditinjau','Menunggu Persetujuan'=>'Menunggu Persetujuan'] as $k=>$l)<a class="{{ $status===$k?'on':'' }}" href="{{ route('admin.permintaan.index',['status'=>$k]) }}">{{ __($l) }} · {{ $hitung[$k] }}</a>@endforeach<a class="{{ $status==='semua'?'on':'' }}" href="{{ route('admin.permintaan.index',['status'=>'semua']) }}">{{ __('Semua') }}</a></div>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>{{ __('Kode') }}</th><th>{{ __('Pelanggan') }}</th><th>{{ __('Perayaan') }}</th><th>{{ __('Dibutuhkan') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead><tbody>
@forelse($pesanan as $p)<tr><td><b>{{ $p->kode }}</b></td><td>{{ $p->user->name }}</td><td>{{ $p->kategoriEvent?->nama_kategori ?? '—' }}</td><td>{{ $p->tanggal_dibutuhkan?->translatedFormat('d M Y') ?? '—' }}</td><td><x-badge :s="$p->status"/></td><td style="text-align:right"><a class="btn btn-line btn-sm" href="{{ route('admin.permintaan.show',$p) }}">{{ __('Tinjau') }}</a></td></tr>
@empty<tr><td colspan="6" style="text-align:center;padding:40px;color:var(--muted)">{{ __('Tidak ada permintaan pada status ini.') }}</td></tr>@endforelse</tbody></table></div>
{{ $pesanan->links() }}
@endsection
