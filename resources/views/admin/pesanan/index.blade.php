@extends('layouts.admin')
@section('title', __('Semua pesanan'))
@section('heading', __('Semua pesanan'))
@section('content')
<form method="GET" class="filters panel-box" style="display:flex;gap:14px;flex-wrap:wrap;margin-bottom:20px;padding:18px">
    <div class="field"><label>{{ __('Cari') }}</label><input name="q" value="{{ $filter['q'] ?? '' }}" placeholder="{{ __('Nama atau nomor') }}"></div>
    <div class="field"><label>{{ __('Status pesanan') }}</label><select name="status"><option value="">{{ __('Semua') }}</option>@foreach(['Diajukan','Ditinjau','Menunggu Persetujuan','Disetujui','Diproduksi','Siap Dikirim','Dikirim','Selesai','Dibatalkan'] as $s)<option @selected(($filter['status'] ?? '')===$s)>{{ $s }}</option>@endforeach</select></div>
    <div class="field"><label>{{ __('Jenis') }}</label><select name="jenis"><option value="">{{ __('Semua') }}</option><option value="ready" @selected(($filter['jenis'] ?? '')==='ready')>{{ __('Siap pakai') }}</option><option value="custom" @selected(($filter['jenis'] ?? '')==='custom')>Custom</option></select></div>
    <div style="align-self:end"><button class="btn btn-primary btn-sm">{{ __('Terapkan') }}</button></div>
</form>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>{{ __('Kode') }}</th><th>{{ __('Pelanggan') }}</th><th>{{ __('Pesanan') }}</th><th>{{ __('Pembayaran') }}</th><th>{{ __('Pengiriman') }}</th><th></th></tr></thead><tbody>
@forelse($pesanan as $p)<tr><td><b>{{ $p->kode }}</b><br><small style="color:var(--muted)">{{ $p->jenis_pesanan === 'custom' ? 'Custom' : __('Siap pakai') }}</small></td><td>{{ $p->user->name }}</td><td><x-badge :s="$p->status"/></td><td><x-badge :s="$p->status_bayar"/></td><td><x-badge :s="$p->status_kirim"/></td><td style="text-align:right"><a class="btn btn-line btn-sm" href="{{ route('admin.pesanan.show',$p) }}">{{ __('Detail') }}</a></td></tr>
@empty<tr><td colspan="6" style="text-align:center;padding:40px;color:var(--muted)">{{ __('Tidak ada pesanan.') }}</td></tr>@endforelse</tbody></table></div>
{{ $pesanan->links() }}
@endsection
