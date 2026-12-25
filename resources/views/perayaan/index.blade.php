@extends('layouts.app')
@section('title', __('Perayaan'))
@section('content')
<section class="hero-mini"><div class="container">
    <p class="eyebrow">{{ __('UNTUK SEMUA MOMEN') }}</p>
    <h1>{{ __('Ada banyak alasan') }} <em>{{ __('untuk memberi.') }}</em></h1>
    <p>{{ __('Kurasi momen sepanjang tahun. Setiap kategori memiliki nuansa tersendiri.') }}</p>
</div></section>
<section class="section" style="padding-top:40px"><div class="container">
    @if($kategori->isEmpty())
        <x-empty icon="tag" :title="__('Belum ada perayaan')" :text="__('Kategori perayaan akan tampil di sini.')"/>
    @else
        <div class="cat-grid simple reveal-stagger">
            @foreach($kategori as $k)<x-category-card :k="$k" :sub="trans_choice(':n hampers siap pakai', $k->produk_count, ['n' => $k->produk_count])"/>@endforeach
        </div>
    @endif
</div></section>
@endsection
