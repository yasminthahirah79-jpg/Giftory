@extends('layouts.app')
@section('title', __('Rangkai custom hampers'))
@section('content')
<section class="page-hero"><div class="container">
    <p class="eyebrow">UNIQUELY YOURS</p>
    <h1>{{ __('Kamu yang memilih.') }} <em>{{ __('Kami yang merangkai.') }}</em></h1>
    <p>{{ __('Pilih isi, kemasan, dan ucapan. Tim kami meninjau lalu mengirim penawaran harga. Belum ada pembayaran saat mengajukan permintaan.') }}</p>
</div></section>

<section class="section" style="padding-top:30px"><div class="container">
@guest
    <div class="alert">{{ __('Kamu bisa mencoba builder ini lebih dulu. Untuk mengirim permintaan, silakan masuk atau buat akun.') }} <a class="link" href="{{ route('login') }}">{{ __('Masuk') }}</a></div>
@endguest
<form method="POST" action="{{ route('custom.store') }}" data-wiz data-start="{{ $errors->any() ? 3 : 1 }}"
      data-msg-items="{{ __('Pilih minimal satu isi hampers.') }}" data-msg-pack="{{ __('Pilih satu kemasan.') }}" data-msg-fill="{{ __('Lengkapi data yang wajib diisi.') }}">
@csrf
    <div class="wiz-marks">
        <span data-mark="1"><b>1</b>{{ __('Isi hadiah') }}</span>
        <span data-mark="2"><b>2</b>{{ __('Kemasan') }}</span>
        <span data-mark="3"><b>3</b>{{ __('Detail & ucapan') }}</span>
        <span data-mark="4"><b>4</b>{{ __('Tinjau') }}</span>
    </div>

    @if($errors->any())<div class="alert bad">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

    <div class="wiz-grid">
    <div>
        {{-- Langkah 1 --}}
        <div data-step="1">
            <h2 style="font-size:2.2rem;margin-bottom:6px">{{ __('Pilih isi hampers') }}</h2>
            <p style="color:var(--muted);margin-bottom:22px">{{ __('Harga di bawah adalah harga acuan. Harga akhir ditentukan melalui penawaran admin.') }}</p>
            <div class="tools inline-form" style="margin-bottom:22px">
                <div class="field"><label>{{ __('Cari isi hadiah') }}</label><input type="search" data-search placeholder="{{ __('Teh, cokelat, lilin…') }}"></div>
            </div>
            <div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px">
                @foreach($hadiah as $h)
                <div class="item-card" data-item data-name="{{ $h->nama }}" data-lbl-sel="{{ __('Terpilih') }}">
                    <div class="frame"><img src="{{ \App\Support\Img::url('options', $h->nama, $h->gambar) }}" alt="{{ $h->nama }}" loading="lazy"></div>
                    <div>
                        <h4>{{ $h->nama }}</h4>
                        <small>@rp($h->harga_tambahan) / item · {{ __('Harga acuan') }} <b data-state style="color:var(--accent)"></b></small>
                        <input type="number" name="isi[{{ $h->id_hadiah }}]" value="{{ old('isi.'.$h->id_hadiah, 0) }}" min="0" max="50" hidden>
                        <button type="button" class="btn btn-line btn-sm" data-add>{{ __('Tambahkan') }} <x-icon n="plus" style="width:14px;height:14px"/></button>
                        <div class="qty" data-qtyw style="display:none">
                            <button type="button" data-dec aria-label="-"><x-icon n="minus" style="width:14px;height:14px"/></button>
                            <span class="qv" style="min-width:22px;text-align:center"></span>
                            <button type="button" data-inc aria-label="+"><x-icon n="plus" style="width:14px;height:14px"/></button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <p data-empty style="display:none;color:var(--muted);margin-top:18px">{{ __('Tidak ada isi yang cocok dengan pencarianmu.') }}</p>
            <div class="actions-bar" style="margin-top:30px;justify-content:flex-end"><button type="button" class="btn btn-primary" data-next>{{ __('Lanjut ke kemasan') }} <x-icon n="arrow"/></button></div>
        </div>

        {{-- Langkah 2 --}}
        <div data-step="2" style="display:none">
            <h2 style="font-size:2.2rem;margin-bottom:6px">{{ __('Pilih kemasan') }}</h2>
            <p style="color:var(--muted);margin-bottom:22px">{{ __('Kemasan yang membungkus ceritamu.') }}</p>
            <div style="display:grid;gap:14px">
                @foreach($kemasan as $k)
                <label class="pack">
                    <input type="radio" name="id_kemasan" value="{{ $k->id_kemasan }}" data-name="{{ $k->nama_kemasan }}" @checked(old('id_kemasan') == $k->id_kemasan)>
                    <div class="frame"><img src="{{ \App\Support\Img::url('options', $k->nama_kemasan, $k->gambar) }}" alt="{{ $k->nama_kemasan }}" loading="lazy"></div>
                    <div><h4>{{ $k->nama_kemasan }}</h4><small>@rp($k->harga_tambahan) · {{ __('Harga acuan') }}</small></div>
                    <span class="pick">{{ __('Pilih') }}</span>
                </label>
                @endforeach
            </div>
            <div class="actions-bar" style="margin-top:30px;justify-content:space-between"><button type="button" class="btn btn-ghost" data-prev><x-icon n="arrow-l"/> {{ __('Kembali') }}</button><button type="button" class="btn btn-primary" data-next>{{ __('Lanjut ke detail') }} <x-icon n="arrow"/></button></div>
        </div>

        {{-- Langkah 3 --}}
        <div data-step="3" style="display:none">
            <h2 style="font-size:2.2rem;margin-bottom:22px">{{ __('Detail & ucapan') }}</h2>
            <div class="row2">
                <div class="field"><label>{{ __('Kategori perayaan') }}</label>
                    <select name="id_kategori">@foreach($kategori as $c)<option value="{{ $c->id_kategori }}" @selected(old('id_kategori', $acaraDipilih) == $c->id_kategori)>{{ $c->nama_kategori }}</option>@endforeach</select></div>
                <div class="field"><label>{{ __('Jumlah hampers') }}</label><input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" max="100" required></div>
            </div>
            <div class="row2">
                <div class="field"><label>{{ __('Tanggal dibutuhkan') }}</label><input type="date" name="tanggal_dibutuhkan" value="{{ old('tanggal_dibutuhkan') }}" min="{{ now()->toDateString() }}" required>@error('tanggal_dibutuhkan')<div class="err">{{ $message }}</div>@enderror</div>
                <div class="field"><label>{{ __('Nama penerima') }}</label><input type="text" name="nama_penerima" value="{{ old('nama_penerima') }}" required></div>
            </div>
            <div class="field"><label>{{ __('Nomor telepon penerima') }}</label><input type="tel" name="no_telepon_penerima" value="{{ old('no_telepon_penerima') }}"></div>
            <div class="field"><label>{{ __('Alamat pengiriman') }}</label><textarea name="alamat_pengiriman" required>{{ old('alamat_pengiriman', auth()->user()->alamat ?? '') }}</textarea></div>
            <div class="field"><label>{{ __('Catatan') }}</label><textarea name="catatan" placeholder="{{ __('Alergi, warna favorit, permintaan khusus…') }}">{{ old('catatan') }}</textarea></div>
            <div class="panel-box" style="margin-top:8px">
                <label class="switch"><input type="checkbox" name="kartu_aktif" value="1" data-toggle-target="#kartu" @checked(old('isi_ucapan'))> {{ __('Tambahkan kartu ucapan (opsional)') }}</label>
                <div id="kartu" style="margin-top:20px">
                    <div class="row2">
                        <div class="field"><label>{{ __('Untuk / Kepada') }}</label><input type="text" name="kartu_nama_penerima" value="{{ old('kartu_nama_penerima') }}" required></div>
                        <div class="field"><label>{{ __('Dari') }}</label><input type="text" name="nama_pengirim" value="{{ old('nama_pengirim', auth()->user()->name ?? '') }}" required></div>
                    </div>
                    <div class="field" style="margin:0"><label>{{ __('Pesan') }}</label><textarea name="isi_ucapan" maxlength="500" required>{{ old('isi_ucapan') }}</textarea></div>
                </div>
            </div>
            <div class="actions-bar" style="margin-top:30px;justify-content:space-between"><button type="button" class="btn btn-ghost" data-prev><x-icon n="arrow-l"/> {{ __('Kembali') }}</button><button type="button" class="btn btn-primary" data-next>{{ __('Tinjau permintaan') }} <x-icon n="arrow"/></button></div>
        </div>

        {{-- Langkah 4 --}}
        <div data-step="4" style="display:none">
            <h2 style="font-size:2.2rem;margin-bottom:22px">{{ __('Tinjau permintaanmu') }}</h2>
            <div class="panel-box review">
                <dl>
                    <dt>{{ __('Isi hampers') }}</dt><dd><ul data-rev-items style="list-style:none;display:grid;gap:4px"></ul></dd>
                    <dt>{{ __('Kemasan') }}</dt><dd data-rev-pack>—</dd>
                    <dt>{{ __('Perayaan') }}</dt><dd data-rev="id_kategori">—</dd>
                    <dt>{{ __('Jumlah hampers') }}</dt><dd data-rev="jumlah">—</dd>
                    <dt>{{ __('Tanggal dibutuhkan') }}</dt><dd data-rev="tanggal_dibutuhkan">—</dd>
                    <dt>{{ __('Nama penerima') }}</dt><dd data-rev="nama_penerima">—</dd>
                    <dt>{{ __('Alamat pengiriman') }}</dt><dd data-rev="alamat_pengiriman">—</dd>
                    <dt>{{ __('Catatan') }}</dt><dd data-rev="catatan">—</dd>
                </dl>
                <div data-rev-card style="margin-top:18px;padding-top:18px;border-top:1px solid var(--line)"><dl>
                    <dt>{{ __('Kartu ucapan') }}</dt><dd><i data-rev="isi_ucapan"></i><br><small>— <span data-rev="nama_pengirim"></span></small></dd></dl></div>
                <button type="button" class="link" data-goto="1" style="margin-top:18px;font-size:.88rem">{{ __('Ubah pilihan') }}</button>
            </div>
            <p class="pill-note">{{ __('Harga ditentukan melalui penawaran admin. Belum ada pembayaran saat mengajukan permintaan.') }}</p>
            <div class="actions-bar" style="margin-top:24px;justify-content:space-between"><button type="button" class="btn btn-ghost" data-prev><x-icon n="arrow-l"/> {{ __('Kembali') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Kirim permintaan custom') }} <x-icon n="arrow"/></button></div>
        </div>
    </div>

    <aside class="sum-box rv">
        <p class="eyebrow">{{ __('RINGKASAN') }}</p>
        <h3>{{ __('Hampers pilihanmu') }}</h3>
        <p style="font-size:.88rem;color:var(--muted)"><span data-sum-count>0</span> {{ __('isi dipilih') }}</p>
        <ul data-sum-items></ul>
        <div class="sum-line"><span>{{ __('Kemasan') }}</span><b data-sum-pack>—</b></div>
        <div class="sum-line"><span>{{ __('Perayaan') }}</span><b data-sum-occ>—</b></div>
        <div class="sum-line"><span>{{ __('Jumlah') }}</span><b data-sum-qty>1</b></div>
        <p class="note">{{ __('Harga ditentukan melalui penawaran admin. Belum ada pembayaran saat mengajukan permintaan.') }}</p>
    </aside>
    </div>
</form>
</div></section>
@endsection
