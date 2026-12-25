@php($det = $pesanan->detailPesanan->first())
<div class="panel-box"><h3>{{ __('Isi pesanan') }}</h3>
@if($pesanan->jenis_pesanan === 'custom')
    <dl class="kv"><dt>{{ __('Kemasan') }}</dt><dd>{{ $det?->opsiKemasan?->nama_kemasan ?? '—' }} @if($det?->opsiKemasan)<small style="color:var(--muted)">(@rp($det->opsiKemasan->harga_tambahan))</small>@endif</dd>
    <dt>{{ __('Isi hampers') }}</dt><dd><ul style="list-style:none;display:grid;gap:4px">@foreach($det?->detailIsiCustom ?? [] as $i)<li>{{ $i->opsiHadiah->nama }} × {{ $i->jumlah }} <small style="color:var(--muted)">(@rp($i->opsiHadiah->harga_tambahan))</small></li>@endforeach</ul></dd>
    <dt>{{ __('Jumlah hampers') }}</dt><dd>{{ $det?->jumlah }}</dd>
    <dt>{{ __('Estimasi acuan') }}</dt><dd>@rp($pesanan->estimasi) <small style="color:var(--muted)">{{ __('(bukan harga final)') }}</small></dd></dl>
@else
    <dl class="kv"><dt>{{ __('Produk') }}</dt><dd>{{ $det?->produk?->nama_produk }}</dd><dt>{{ __('Jumlah hampers') }}</dt><dd>{{ $det?->jumlah }}</dd><dt>{{ __('Harga satuan') }}</dt><dd>@rp($det?->harga_satuan)</dd></dl>
@endif
</div>
<div class="panel-box"><h3>{{ __('Penerima & pengiriman') }}</h3>
    <dl class="kv"><dt>{{ __('Pemesan') }}</dt><dd>{{ $pesanan->user->name }} · {{ $pesanan->user->email }}</dd><dt>{{ __('Penerima') }}</dt><dd>{{ $pesanan->nama_penerima }} · {{ $pesanan->no_telepon_penerima ?: '—' }}</dd><dt>{{ __('Alamat') }}</dt><dd>{{ $pesanan->alamat_pengiriman }}</dd>
    @if($pesanan->tanggal_dibutuhkan)<dt>{{ __('Dibutuhkan') }}</dt><dd>{{ $pesanan->tanggal_dibutuhkan->translatedFormat('d F Y') }}</dd>@endif
    @if($pesanan->kategoriEvent)<dt>{{ __('Perayaan') }}</dt><dd>{{ $pesanan->kategoriEvent->nama_kategori }}</dd>@endif
    @if($pesanan->catatan)<dt>{{ __('Catatan') }}</dt><dd>{{ $pesanan->catatan }}</dd>@endif</dl>
    @if($pesanan->kartuUcapan)<div class="bank" style="margin-top:14px"><small>{{ __('KARTU UCAPAN') }}</small><br><i>"{{ $pesanan->kartuUcapan->isi_ucapan }}"</i><br><small>{{ __('Untuk') }} {{ $pesanan->kartuUcapan->nama_penerima }} · {{ __('Dari') }} {{ $pesanan->kartuUcapan->nama_pengirim }}</small></div>@endif
</div>
