@extends('layouts.app')
@section('title', $acara ? __('Hadiah untuk :acara', ['acara' => $acara->nama_kategori]) : __('Koleksi'))
@section('content')
<section class="hero-mini"><div class="container">
    <p class="eyebrow">{{ __('HADIAH YANG BERCERITA') }}</p>
    <h1>@if($acara){{ __('Hadiah untuk') }} <em>{{ $acara->nama_kategori }}</em>@else{{ __('Koleksi penuh') }} <em>{{ __('makna') }}</em>@endif</h1>
    <p>{{ __('Temukan hadiah yang terasa personal, untuk setiap cerita.') }}</p>
</div></section>
<section class="section" style="padding-top:30px"><div class="container">
    <form method="GET" action="{{ route('koleksi.index') }}" class="filters">
        @if($acara)<input type="hidden" name="acara" value="{{ $acara->id_kategori }}">@endif
        <div class="field" style="flex:3 1 260px"><label for="q">{{ __('Cari') }}</label><input id="q" type="search" name="q" value="{{ $q }}" placeholder="{{ __('Cari hampers, isi hadiah, atau perayaan…') }}"></div>
        <div class="field"><label for="urut">{{ __('Urutkan') }}</label>
            <select id="urut" name="urut" onchange="this.form.submit()">
                @foreach(['pilihan' => 'Pilihan Giftory', 'termurah' => 'Harga terendah', 'termahal' => 'Harga tertinggi', 'terbaru' => 'Terbaru'] as $v => $l)<option value="{{ $v }}" @selected($urut === $v)>{{ __($l) }}</option>@endforeach
            </select></div>
        <button class="btn btn-primary" type="submit"><x-icon n="search"/> {{ __('Cari') }}</button>
    </form>

    <nav class="chips" aria-label="{{ __('Perayaan') }}">
        <a href="{{ route('koleksi.index', array_filter(['q' => $q ?: null, 'urut' => $urut !== 'pilihan' ? $urut : null])) }}" class="{{ ! $acara ? 'on' : '' }}">{{ __('Semua') }}</a>
        @foreach($kategori as $k)<a href="{{ route('koleksi.index', array_filter(['acara' => $k->id_kategori, 'q' => $q ?: null, 'urut' => $urut !== 'pilihan' ? $urut : null])) }}" class="{{ $acara?->id_kategori === $k->id_kategori ? 'on' : '' }}">{{ $k->nama_kategori }}</a>@endforeach
    </nav>

    <div class="sec-row">
        <p style="color:var(--muted)">{{ trans_choice(':n hampers siap pakai', $produk->total(), ['n' => $produk->total()]) }} · {{ $acara ? $acara->nama_kategori : __('Semua perayaan') }}</p>
        <a href="{{ route('custom.create', $acara ? ['acara' => $acara->id_kategori] : []) }}" class="btn btn-line btn-sm">{{ __('Rangkai custom hampers') }} <x-icon n="arrow"/></a>
    </div>

    @if($produk->isEmpty())
        @if($q !== '')
            <x-empty icon="search" :title="__('Tidak ada hasil pencarian')" :text="__('Coba kata kunci lain atau hapus filter perayaan.')"><a href="{{ route('koleksi.index') }}" class="btn btn-primary btn-sm">{{ __('Hapus filter') }}</a></x-empty>
        @else
            <x-empty icon="gift" :title="__('Sedang dikurasi untuk :acara', ['acara' => $acara?->nama_kategori ?? ''])" :text="__('Rangkai hampers custom untuk momen ini. Tim Giftory akan menyiapkan penawaran khusus untukmu.')"><a href="{{ route('custom.create', $acara ? ['acara' => $acara->id_kategori] : []) }}" class="btn btn-primary btn-sm">{{ __('Buat custom') }}</a></x-empty>
        @endif
    @else
        <div class="grid reveal-stagger">@foreach($produk as $p)<x-product-card :p="$p"/>@endforeach</div>
        {{ $produk->links() }}
    @endif

    <div class="cta-band rv" style="margin-top:80px;padding:60px 24px"><h2 style="font-size:clamp(1.8rem,3.4vw,2.8rem)">{{ __('Belum menemukan yang pas?') }} <em>{{ __('Buat hampers yang benar-benar personal.') }}</em></h2><a href="{{ route('custom.create') }}" class="btn btn-light">{{ __('Buat custom') }} <x-icon n="arrow"/></a></div>
</div></section>
@endsection
