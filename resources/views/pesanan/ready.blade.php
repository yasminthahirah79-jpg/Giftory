@extends('layouts.app')
@section('title', __('Pesan').' '.$produk->nama_produk)
@section('content')
<section class="page-hero"><div class="container"><p class="eyebrow">{{ __('PEMESANAN') }}</p><h1>{{ __('Lengkapi') }} <em>{{ __('pesananmu') }}</em></h1></div></section>
<section class="section" style="padding-top:30px"><div class="container">
<form method="POST" action="{{ route('pesan.store', $produk) }}" class="two-col">
    @csrf
    <div>
        @if($errors->any())<div class="alert bad">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
        @php($pesanan = new \App\Models\Pesanan()) @php($acara = $acaraDipilih) @php($jumlah = request('jumlah', 1))
        @include('pesanan._form', ['kategori' => $kategori])
    </div>
    <aside class="sum-box sticky">
        <div class="frame" style="aspect-ratio:4/3;margin-bottom:18px"><img src="{{ \App\Support\Img::url('products', $produk->nama_produk, $produk->gambar) }}" alt="{{ $produk->nama_produk }}"></div>
        <p class="eyebrow">{{ __('SIAP PAKAI · HARGA TETAP') }}</p>
        <h3>{{ $produk->nama_produk }}</h3>
        <div class="sum-line"><span>{{ __('Harga satuan') }}</span><b>@rp($produk->harga)</b></div>
        <div class="sum-line total"><span>{{ __('Total') }}</span><span data-live-total data-unit="{{ $produk->harga }}">@rp($produk->harga)</span></div>
        <button class="btn btn-primary btn-block" style="margin-top:16px">{{ __('Buat pesanan & lanjut bayar') }} <x-icon n="arrow"/></button>
        <p class="note">{{ __('Pembayaran manual 100% dengan transfer bank atau QRIS. Produksi dimulai setelah pembayaran diverifikasi admin.') }}</p>
    </aside>
</form>
</div></section>
@endsection
