@extends('layouts.app')
@section('title', __('Pesanan saya'))
@section('content')
<section class="page-hero"><div class="container"><p class="eyebrow">{{ __('PESANAN SAYA') }}</p><h1>{{ __('Cerita') }} <em>{{ __('hadiahmu') }}</em></h1></div></section>
<section class="section" style="padding-top:30px"><div class="container" style="max-width:980px">
    <div class="tabs-nav">@foreach(['semua'=>'Semua','aktif'=>'Aktif','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'] as $k=>$l)<a href="{{ route('pesanan.index', ['tab'=>$k]) }}" class="{{ $tab===$k?'on':'' }}">{{ __($l) }}</a>@endforeach</div>
    @forelse($pesanan as $p)
        @php($d = $p->detailPesanan->first())
        <a href="{{ route('pesanan.show', $p) }}" class="order-card rv">
            <div>
                <p class="eyebrow">{{ $p->kode }} · {{ $p->jenis_pesanan === 'custom' ? __('Custom hampers') : __('Siap pakai') }}</p>
                <h3>{{ $p->jenis_pesanan === 'custom' ? __('Hampers custom').($p->kategoriEvent ? ' · '.$p->kategoriEvent->nama_kategori : '') : ($d?->produk?->nama_produk ?? __('Hampers')) }}</h3>
                <div class="mini">
                    <div><small>{{ __('PESANAN') }}</small><x-badge :s="$p->status"/></div>
                    <div><small>{{ __('PEMBAYARAN') }}</small><x-badge :s="$p->status_bayar"/></div>
                    <div><small>{{ __('PENGIRIMAN') }}</small><x-badge :s="$p->status_kirim"/></div>
                </div>
            </div>
            <div style="text-align:right"><div class="price">{{ $p->harga_final ? \App\Support\Img::rupiah($p->harga_final) : __('Menunggu penawaran') }}</div><small style="color:var(--muted)">{{ $p->tanggal_pesanan?->translatedFormat('d M Y') }}</small></div>
        </a>
    @empty
        <x-empty icon="gift" :title="__('Belum ada pesanan')" :text="__('Mulai cerita hadiah pertamamu.')"><a href="{{ route('koleksi.index') }}" class="btn btn-primary" style="margin-top:18px">{{ __('Jelajahi koleksi') }}</a></x-empty>
    @endforelse
    {{ $pesanan->links() }}
</div></section>
@endsection
