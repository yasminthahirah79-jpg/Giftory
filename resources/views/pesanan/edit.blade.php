@extends('layouts.app')
@section('title', __('Ubah permintaan'))
@section('content')
<section class="page-hero"><div class="container"><p class="eyebrow">{{ $pesanan->kode }}</p><h1>{{ __('Ubah') }} <em>{{ __('detail permintaan') }}</em></h1><p>{{ __('Detail hanya dapat diubah selama permintaan masih berstatus Diajukan.') }}</p></div></section>
<section class="section" style="padding-top:30px"><div class="container" style="max-width:820px">
<form method="POST" action="{{ route('pesanan.update', $pesanan) }}">@csrf @method('PUT')
    @if($errors->any())<div class="alert bad">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @php($jumlah = $pesanan->detailPesanan->first()->jumlah ?? 1)
    @include('pesanan._form', ['kategori' => $kategori])
    <div class="actions-bar" style="margin-top:28px"><button class="btn btn-primary">{{ __('Simpan perubahan') }}</button><a href="{{ route('pesanan.show', $pesanan) }}" class="btn btn-ghost">{{ __('Batal') }}</a></div>
</form>
</div></section>
@endsection
