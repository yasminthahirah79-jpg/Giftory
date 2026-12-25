@extends('layouts.admin')
@section('title', __('Susun penawaran'))
@section('heading', __('Susun penawaran').' · '.$pesanan->kode)
@section('content')
<div class="two-col"><div>
@if($pesanan->status !== 'Ditinjau')<div class="alert bad">{{ __('Penawaran hanya dapat dikirim saat status Ditinjau.') }}</div>@endif
<form method="POST" action="{{ route('admin.penawaran.store',$pesanan) }}" class="panel-box">@csrf
    <p class="eyebrow">{{ __('PENAWARAN') }} v{{ ($pesanan->penawaran->max('versi') ?? 0) + 1 }}</p><h3>{{ __('Harga untuk customer') }}</h3><br>
    <div class="row2"><div class="field"><label>{{ __('Harga total (Rp)') }}</label><input type="number" name="harga_total" min="1" value="{{ old('harga_total', (int) $pesanan->estimasi ?: '') }}" required>@error('harga_total')<div class="err">{{ $message }}</div>@enderror<div class="hint">{{ __('Terisi otomatis dari estimasi acuan. Sesuaikan bila perlu.') }}</div></div>
    <div class="field"><label>{{ __('Estimasi selesai') }}</label><input type="date" name="estimasi_selesai" value="{{ old('estimasi_selesai') }}" min="{{ now()->toDateString() }}" required>@error('estimasi_selesai')<div class="err">{{ $message }}</div>@enderror</div></div>
    <div class="field"><label>{{ __('Catatan untuk customer') }}</label><textarea name="catatan_admin">{{ old('catatan_admin') }}</textarea></div>
    <button class="btn btn-primary" @disabled($pesanan->status !== 'Ditinjau')>{{ __('Kirim penawaran') }}</button>
</form>
@if($pesanan->penawaran->count())<div class="panel-box"><h3>{{ __('Riwayat versi') }}</h3>@foreach($pesanan->penawaran->sortByDesc('versi') as $w)<div class="quote-card" style="margin-top:12px"><b>v{{ $w->versi }}</b> · @rp($w->harga_total)@if($w->catatan_customer)<p style="color:var(--muted);font-size:.86rem;margin-top:6px">{{ __('Revisi customer') }}: {{ $w->catatan_customer }}</p>@endif</div>@endforeach</div>@endif
</div><aside>@include('admin._isi')</aside></div>
@endsection
