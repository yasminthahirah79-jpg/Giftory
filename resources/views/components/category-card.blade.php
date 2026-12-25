@props(['k', 'sub' => null])
<a href="{{ route('koleksi.index', ['acara' => $k->id_kategori]) }}" {{ $attributes->merge(['class' => 'cat rv']) }}>
    <div class="frame"><img src="{{ \App\Support\Img::url('categories', $k->nama_kategori, $k->gambar) }}" alt="{{ __('Hampers untuk :acara', ['acara' => $k->nama_kategori]) }}" loading="lazy" width="600" height="750"></div>
    <span class="go"><x-icon n="arrow"/></span>
    <div class="cat-body">
        @if($sub)<small>{{ $sub }}</small>@endif
        <h3>{{ $k->nama_kategori }}</h3>
        <p>{{ __($k->deskripsi) }}</p>
    </div>
</a>
