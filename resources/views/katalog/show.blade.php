@extends('layouts.app')
@section('title', $produk->nama_produk)
@section('desc', \Illuminate\Support\Str::limit($produk->deskripsi, 150))
@section('content')
<section class="section" style="padding-top:34px"><div class="container">
    <nav class="crumbs" style="margin-bottom:34px"><a href="{{ route('home') }}">{{ __('Beranda') }}</a> / <a href="{{ route('koleksi.index') }}">{{ __('Koleksi') }}</a> / <span>{{ $produk->nama_produk }}</span></nav>
    <div class="pd">
        <div class="frame rv rv-l"><img src="{{ \App\Support\Img::url('products', $produk->nama_produk, $produk->gambar) }}" alt="{{ $produk->nama_produk }}" width="900" height="1125"></div>
        <div class="rv rv-r">
            <p class="eyebrow">{{ __('SIAP PAKAI · HARGA TETAP') }}</p>
            <h1>{{ $produk->nama_produk }}</h1>
            <p class="tagline">{{ $produk->kategoriEvent?->nama_kategori ? __('Untuk :acara', ['acara' => $produk->kategoriEvent->nama_kategori]) : '' }}</p>
            <div class="pd-price">@rp($produk->harga)</div>
            <p style="color:var(--muted);margin:8px 0 22px;font-size:.9rem"><x-icon n="check" style="color:var(--emerald)"/> {{ __('Tersedia') }} · {{ __('Dirangkai dalam 3–5 hari kerja') }}</p>
            <p class="eyebrow" style="margin-bottom:6px">{{ __('ISI HAMPERS') }}</p>
            <p style="color:var(--muted)">{{ $produk->deskripsi }}</p>
            <p style="font-size:.84rem;color:var(--muted);margin:16px 0 26px;border-left:2px solid var(--rose);padding-left:14px">{{ __('Isi dan kemasan sudah ditentukan dan tidak dapat diubah. Kartu ucapan bersifat opsional.') }}</p>

            @if(auth()->check() && auth()->user()->isAdmin())
                <p class="alert">{{ __('Kamu masuk sebagai admin. Pemesanan hanya tersedia untuk akun pelanggan.') }}</p>
            @else
            <form method="GET" action="{{ route('pesan.create', $produk) }}" style="display:grid;gap:18px">
                <div><span class="lbl">{{ __('Jumlah hampers') }}</span>
                    <div class="qty" data-qty data-min="1" data-max="100"><button type="button" data-dec aria-label="-"><x-icon n="minus" style="width:14px;height:14px"/></button><input type="number" name="jumlah" value="1" min="1" max="100" aria-label="{{ __('Jumlah hampers') }}"><button type="button" data-inc aria-label="+"><x-icon n="plus" style="width:14px;height:14px"/></button></div></div>
                <div class="inline-form" style="gap:18px">
                    <button type="submit" class="btn btn-primary">{{ __('Pesan sekarang') }} <x-icon n="arrow"/></button>
                    <a href="{{ route('custom.create') }}" class="link" style="font-size:.9rem">{{ __('Ingin isi berbeda? Rangkai custom') }}</a>
                </div>
            </form>
            @endif

            <div class="perks">
                <div><x-icon n="heart"/><span><b>{{ __('Dikurasi dengan hati') }}</b>{{ __('Bahan berkualitas dan produk artisan lokal.') }}</span></div>
                <div><x-icon n="shield"/><span><b>{{ __('Dikirim dengan aman') }}</b>{{ __('Kemasan pelindung untuk setiap hampers.') }}</span></div>
                <div><x-icon n="wallet"/><span><b>{{ __('Pembayaran manual') }}</b>{{ __('Transfer bank / QRIS, 100% sebelum produksi.') }}</span></div>
            </div>
        </div>
    </div>
</div></section>
@if($terkait->count())
<section class="section alt"><div class="container">
    <div class="sec-row"><div><p class="eyebrow">GIFTORY SIGNATURE</p><h2 style="font-size:clamp(2rem,4vw,3.2rem);margin-top:8px">{{ __('Mungkin kamu suka') }}</h2></div></div>
    <div class="grid reveal-stagger">@foreach($terkait as $p)<x-product-card :p="$p"/>@endforeach</div>
</div></section>
@endif
@endsection
