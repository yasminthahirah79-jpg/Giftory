@props(['p', 'acara' => null])
<article class="card rv">
    <a href="{{ route('koleksi.show', $p) }}" class="frame" aria-label="{{ $p->nama_produk }}">
        <img src="{{ \App\Support\Img::url('products', $p->nama_produk, $p->gambar) }}" alt="{{ $p->nama_produk }}" loading="lazy" width="600" height="750">
    </a>
    <div>
        <p class="eyebrow">{{ $p->kategoriEvent?->nama_kategori ?? __('Giftory Signature') }}</p>
        <h3 style="margin-top:6px"><a href="{{ route('koleksi.show', $p) }}">{{ $p->nama_produk }}</a></h3>
    </div>
    <div class="meta">
        <span class="price">@rp($p->harga)</span>
        <a href="{{ route('koleksi.show', $p) }}" class="link" style="font-size:.84rem">{{ __('Lihat detail') }}</a>
    </div>
</article>
