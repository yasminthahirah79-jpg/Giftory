@php($k = $pesanan->kartuUcapan ?? null)
<div class="row2">
    <div class="field"><label>{{ __('Kategori perayaan') }}</label>
        <select name="id_kategori">@foreach($kategori as $c)<option value="{{ $c->id_kategori }}" @selected(old('id_kategori', $acara ?? $pesanan->id_kategori ?? null) == $c->id_kategori)>{{ $c->nama_kategori }}</option>@endforeach</select></div>
    <div class="field"><label>{{ __('Jumlah hampers') }}</label>
        <div class="qty" data-qty data-min="1" data-max="100"><button type="button" data-dec aria-label="-"><x-icon n="minus" style="width:14px;height:14px"/></button><input type="number" name="jumlah" value="{{ old('jumlah', $jumlah ?? 1) }}" min="1" max="100" required><button type="button" data-inc aria-label="+"><x-icon n="plus" style="width:14px;height:14px"/></button></div>
        @error('jumlah')<div class="err">{{ $message }}</div>@enderror</div>
</div>
<div class="row2">
    <div class="field"><label>{{ __('Tanggal dibutuhkan') }}</label><input type="date" name="tanggal_dibutuhkan" value="{{ old('tanggal_dibutuhkan', optional($pesanan->tanggal_dibutuhkan ?? null)->toDateString()) }}" min="{{ now()->toDateString() }}" required>@error('tanggal_dibutuhkan')<div class="err">{{ $message }}</div>@enderror</div>
    <div class="field"><label>{{ __('Nama penerima') }}</label><input type="text" name="nama_penerima" value="{{ old('nama_penerima', $pesanan->nama_penerima ?? '') }}" required>@error('nama_penerima')<div class="err">{{ $message }}</div>@enderror</div>
</div>
<div class="field"><label>{{ __('Nomor telepon penerima') }}</label><input type="tel" name="no_telepon_penerima" value="{{ old('no_telepon_penerima', $pesanan->no_telepon_penerima ?? '') }}">@error('no_telepon_penerima')<div class="err">{{ $message }}</div>@enderror</div>
<div class="field"><label>{{ __('Alamat pengiriman') }}</label><textarea name="alamat_pengiriman" required>{{ old('alamat_pengiriman', $pesanan->alamat_pengiriman ?? auth()->user()->alamat) }}</textarea>@error('alamat_pengiriman')<div class="err">{{ $message }}</div>@enderror</div>
<div class="field"><label>{{ __('Catatan') }}</label><textarea name="catatan">{{ old('catatan', $pesanan->catatan ?? '') }}</textarea></div>
<div class="panel-box">
    <label class="switch"><input type="checkbox" data-toggle-target="#kartu" @checked(old('isi_ucapan', $k->isi_ucapan ?? null))> {{ __('Tambahkan kartu ucapan (opsional)') }}</label>
    <div id="kartu" style="margin-top:20px">
        <div class="row2">
            <div class="field"><label>{{ __('Untuk / Kepada') }}</label><input type="text" name="kartu_nama_penerima" value="{{ old('kartu_nama_penerima', $k->nama_penerima ?? '') }}"></div>
            <div class="field"><label>{{ __('Dari') }}</label><input type="text" name="nama_pengirim" value="{{ old('nama_pengirim', $k->nama_pengirim ?? auth()->user()->name) }}"></div>
        </div>
        <div class="field" style="margin:0"><label>{{ __('Pesan') }}</label><textarea name="isi_ucapan" maxlength="500">{{ old('isi_ucapan', $k->isi_ucapan ?? '') }}</textarea></div>
    </div>
</div>
