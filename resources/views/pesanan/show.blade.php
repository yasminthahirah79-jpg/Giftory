@extends('layouts.app')
@section('title', $pesanan->kode)
@php
    $p = $pesanan; $s = $p->status; $bayar = $p->status_bayar; $kirim = $p->status_kirim;
    $pw = $p->penawaran_terakhir; $custom = $p->jenis_pesanan === 'custom';
    $det = $p->detailPesanan->first();
    $head = match(true) {
        $s === 'Diajukan' => ['Cerita hadiahmu sedang dimulai.', 'Permintaanmu sudah kami terima. Tim kami akan segera meninjaunya.'],
        $s === 'Ditinjau' => ['Kami sedang merangkai penawaran.', 'Tim kami sedang meninjau permintaanmu dan menyiapkan penawaran harga.'],
        $s === 'Menunggu Persetujuan' => ['Sebuah penawaran, untuk ceritamu.', 'Periksa penawaran di bawah. Kamu dapat menyetujui, meminta revisi, atau menolak.'],
        $s === 'Disetujui' && $bayar === 'Menunggu Verifikasi' => ['Terima kasih. Kami sedang memeriksanya.', 'Bukti pembayaranmu sedang diverifikasi. Produksi dimulai setelah pembayaran terverifikasi.'],
        $s === 'Disetujui' && $bayar === 'Ditolak' => ['Mari unggah bukti yang lebih jelas.', 'Bukti sebelumnya belum dapat kami verifikasi. Silakan unggah ulang.'],
        $s === 'Disetujui' && $bayar === 'Berhasil' => ['Pembayaran diterima.', 'Pesananmu segera masuk antrean produksi.'],
        $s === 'Disetujui' => ['Satu langkah menuju senyum mereka.', 'Selesaikan pembayaran agar hampersmu dapat mulai dirangkai.'],
        $s === 'Diproduksi' => ['Hampersmu sedang dirangkai.', 'Setiap detail disusun dengan teliti oleh tim kami.'],
        $s === 'Siap Dikirim' => ['Hampersmu sudah siap.', 'Sebentar lagi diserahkan kepada kurir.'],
        $s === 'Dikirim' => ['Hadiahmu sedang dalam perjalanan.', 'Pantau perjalanan hadiahmu di bawah.'],
        $s === 'Selesai' => ['Satu hadiah. Banyak cerita indah.', 'Terima kasih sudah memberi bersama Giftory.'],
        default => ['Permintaan telah dibatalkan.', 'Pesanan ini tidak dilanjutkan.'],
    };
    $canCancel = in_array($s, \App\Services\PesananService::BISA_BATAL_CUSTOMER, true);
    $tahap = ['Diajukan','Ditinjau','Menunggu Persetujuan','Disetujui','Diproduksi','Siap Dikirim','Dikirim','Selesai'];
    if (! $custom) $tahap = ['Disetujui','Diproduksi','Siap Dikirim','Dikirim','Selesai'];
    $idx = array_search($s, $tahap, true);
@endphp
@section('content')
<section class="page-hero"><div class="container">
    <nav class="crumbs"><a href="{{ route('pesanan.index') }}">{{ __('Pesanan saya') }}</a> / <span>{{ $p->kode }}</span></nav>
    <p class="eyebrow" style="margin-top:18px">{{ $p->kode }} · {{ $custom ? __('Custom hampers') : __('Siap pakai') }}</p>
    <h1 style="font-size:clamp(2.2rem,5vw,4rem)">{{ __($head[0]) }}</h1>
    <p>{{ __($head[1]) }}</p>
</div></section>

<section class="section" style="padding-top:26px"><div class="container">
    <x-status-trio :p="$p"/>
    @if($s !== 'Dibatalkan' && $idx !== false)
    <div class="progress" style="margin-top:34px">@foreach($tahap as $i => $t)<div class="st {{ $i < $idx ? 'done' : '' }} {{ $i === $idx ? 'done now' : '' }}">{{ __($t) }}</div>@endforeach</div>
    @endif

    <div class="two-col" style="margin-top:30px">
    <div>
        {{-- Penawaran --}}
        @if($custom && $pw)
        <div class="panel-box">
            <p class="eyebrow">{{ __('PENAWARAN') }} · v{{ $pw->versi }}</p>
            <h3>{{ __('Penawaran harga') }}</h3>
            <div class="big-amount" style="margin:10px 0">@rp($pw->harga_total)</div>
            @if($pw->estimasi_selesai)<p style="color:var(--muted);font-size:.9rem">{{ __('Estimasi selesai') }}: {{ \Illuminate\Support\Carbon::parse($pw->estimasi_selesai)->translatedFormat('d F Y') }}</p>@endif
            @if($pw->catatan_admin)<p class="bank" style="margin-top:14px"><b>{{ __('Catatan admin') }}</b><br>{{ $pw->catatan_admin }}</p>@endif
            @if($s === 'Menunggu Persetujuan')
            <div class="actions-bar" style="margin-top:22px">
                <form method="POST" action="{{ route('penawaran.respon', $p) }}" data-confirm="{{ __('Setujui penawaran ini?') }}" data-confirm-text="{{ __('Setelah disetujui, kamu lanjut ke pembayaran penuh.') }}" data-confirm-ok="{{ __('Setujui') }}">@csrf<input type="hidden" name="aksi" value="setuju"><button class="btn btn-emerald">{{ __('Setujui & lanjut bayar') }}</button></form>
                <form method="POST" action="{{ route('penawaran.respon', $p) }}" data-confirm="{{ __('Minta revisi penawaran') }}" data-confirm-text="{{ __('Tulis apa yang ingin diubah.') }}" data-confirm-ok="{{ __('Kirim revisi') }}" data-reason-name="catatan_customer" data-reason-required="1" data-reason-label="{{ __('Catatan revisi') }}" data-reason-placeholder="{{ __('Contoh: ganti kemasan, kurangi isi…') }}">@csrf<input type="hidden" name="aksi" value="revisi"><button class="btn btn-line">{{ __('Minta revisi') }}</button></form>
                <form method="POST" action="{{ route('penawaran.respon', $p) }}" data-confirm="{{ __('Tolak penawaran ini?') }}" data-confirm-text="{{ __('Permintaan akan dibatalkan.') }}" data-confirm-ok="{{ __('Tolak penawaran') }}">@csrf<input type="hidden" name="aksi" value="tolak"><button class="btn btn-ghost">{{ __('Tolak penawaran') }}</button></form>
            </div>
            @endif
            @if($p->penawaran->count() > 1)
            <details style="margin-top:22px"><summary class="link">{{ __('Riwayat penawaran') }}</summary>
                @foreach($p->penawaran->sortByDesc('versi')->skip(1) as $old)
                <div class="quote-card" style="margin-top:12px"><b>v{{ $old->versi }}</b> · @rp($old->harga_total)@if($old->catatan_customer)<p style="color:var(--muted);font-size:.86rem;margin-top:6px">{{ __('Catatanmu') }}: {{ $old->catatan_customer }}</p>@endif</div>
                @endforeach</details>
            @endif
        </div>
        @endif

        {{-- Pembayaran --}}
        @if($s === 'Disetujui' && in_array($bayar, ['Menunggu Pembayaran','Ditolak']))
        <div class="panel-box">
            <p class="eyebrow">{{ __('PEMBAYARAN') }}</p>
            <h3>{{ __('Bayar 100% untuk memulai produksi') }}</h3>
            @if($bayar === 'Ditolak' && $p->pembayaran?->catatan_verifikasi)<div class="alert bad">{{ __('Alasan penolakan') }}: {{ $p->pembayaran->catatan_verifikasi }}</div>@endif
            <form method="POST" action="{{ route('pembayaran.store', $p) }}" enctype="multipart/form-data">@csrf
                <input type="hidden" name="metode_pembayaran" id="metode" value="{{ old('metode_pembayaran','transfer') }}">
                <div data-tabs data-input="#metode" class="pay-tabs"><button type="button" data-tab="transfer">{{ __('Transfer bank') }}</button><button type="button" data-tab="qris">QRIS</button></div>
                <div data-panel="transfer">
                    <div class="bank-row"><div><small style="color:var(--muted)">BCA · a.n. Giftory Indonesia</small><br><b>123 456 7890</b></div><button type="button" class="btn btn-line btn-sm" data-copy="1234567890" data-copied="{{ __('Nomor rekening disalin') }}"><x-icon n="copy" style="width:14px;height:14px"/> {{ __('Salin') }}</button></div>
                    <ol class="steps-num"><li>{{ __('Transfer sesuai total tagihan ke rekening di atas.') }}</li><li>{{ __('Simpan bukti transfer (JPG, PNG, atau PDF).') }}</li><li>{{ __('Unggah buktinya di bawah ini.') }}</li></ol>
                </div>
                <div data-panel="qris" style="display:none">
                    <div class="qris" style="margin:0 0 14px"><svg viewBox="0 0 100 100" width="100%" aria-label="QRIS contoh"><rect width="100" height="100" fill="#fff"/><g fill="#1b1b1b"><rect x="8" y="8" width="26" height="26"/><rect x="66" y="8" width="26" height="26"/><rect x="8" y="66" width="26" height="26"/><rect x="14" y="14" width="14" height="14" fill="#fff"/><rect x="72" y="14" width="14" height="14" fill="#fff"/><rect x="14" y="72" width="14" height="14" fill="#fff"/><rect x="18" y="18" width="6" height="6"/><rect x="76" y="18" width="6" height="6"/><rect x="18" y="76" width="6" height="6"/><rect x="44" y="10" width="8" height="8"/><rect x="42" y="44" width="10" height="10"/><rect x="60" y="56" width="8" height="8"/><rect x="74" y="50" width="12" height="8"/><rect x="50" y="72" width="10" height="14"/><rect x="72" y="74" width="14" height="10"/><rect x="10" y="46" width="12" height="8"/></g></svg></div>
                    <p class="pill-note" style="margin:0 0 14px">{{ __('Ini gambar QRIS contoh (bukan kode aktif). Admin akan mengganti dengan kode QRIS toko sebenarnya.') }}</p>
                </div>
                <div class="bank"><div class="sum-line" style="border:0;padding:3px 0"><span>{{ __('Total tagihan') }}</span><b>@rp($p->harga_final)</b></div></div>
                <div class="row2" style="margin-top:20px">
                    <div class="field"><label>{{ __('Nama pengirim') }}</label><input name="nama_pengirim" value="{{ old('nama_pengirim', auth()->user()->name) }}" required>@error('nama_pengirim')<div class="err">{{ $message }}</div>@enderror</div>
                    <div class="field"><label>{{ __('Waktu pembayaran') }}</label><input type="datetime-local" name="waktu_pembayaran" value="{{ old('waktu_pembayaran') }}"></div>
                </div>
                <label class="filebox"><x-icon n="upload"/><div><b>{{ __('Unggah bukti pembayaran') }}</b></div><small data-fname>{{ __('JPG, PNG, atau PDF · maks. 5 MB') }}</small><input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" data-max="5" data-too-big="{{ __('terlalu besar') }}" required></label>
                @error('bukti')<div class="err">{{ $message }}</div>@enderror @error('metode_pembayaran')<div class="err">{{ $message }}</div>@enderror
                <button class="btn btn-primary btn-block" style="margin-top:20px">{{ __('Kirim bukti pembayaran') }}</button>
            </form>
        </div>
        @endif

        @if($p->pembayaran && in_array($bayar, ['Menunggu Verifikasi','Berhasil']))
        <div class="panel-box"><h3>{{ __('Riwayat pembayaran') }}</h3>
            <dl class="kv"><dt>{{ __('Metode') }}</dt><dd>{{ strtoupper($p->pembayaran->metode_pembayaran) }}</dd><dt>{{ __('Jumlah') }}</dt><dd>@rp($p->pembayaran->jumlah)</dd><dt>{{ __('Status') }}</dt><dd><x-badge :s="$bayar"/></dd>
            @if($p->pembayaran->nama_pengirim)<dt>{{ __('Pengirim') }}</dt><dd>{{ $p->pembayaran->nama_pengirim }}</dd>@endif
            @if($p->pembayaran->bukti_pembayaran)<dt>{{ __('Bukti') }}</dt><dd><a class="link" target="_blank" href="{{ route('pembayaran.bukti', $p) }}">{{ __('Lihat bukti') }}</a></dd>@endif</dl>
        </div>
        @endif

        {{-- Pengiriman --}}
        @if($p->pengiriman && in_array($s, ['Dikirim','Selesai']))
        <div class="panel-box"><p class="eyebrow">{{ __('JEJAK HADIAHMU') }}</p><h3>{{ __('Detail pengiriman') }}</h3>
            <dl class="kv"><dt>{{ __('Kurir') }}</dt><dd>{{ $p->pengiriman->kurir }}</dd><dt>{{ __('No. resi') }}</dt><dd>{{ $p->pengiriman->no_resi }} <button type="button" class="link" data-copy="{{ $p->pengiriman->no_resi }}" data-copied="{{ __('Resi disalin') }}">{{ __('Salin resi') }}</button></dd>
            @if($p->pengiriman->tanggal_kirim)<dt>{{ __('Tanggal kirim') }}</dt><dd>{{ \Illuminate\Support\Carbon::parse($p->pengiriman->tanggal_kirim)->translatedFormat('d F Y') }}</dd>@endif</dl>
            @if($s === 'Dikirim')
            <form method="POST" action="{{ route('pesanan.terima', $p) }}" data-confirm="{{ __('Konfirmasi pesanan diterima?') }}" data-confirm-text="{{ __('Pastikan hampers sudah kamu terima dengan baik.') }}" data-confirm-ok="{{ __('Ya, sudah diterima') }}" style="margin-top:18px">@csrf<button class="btn btn-emerald">{{ __('Konfirmasi pesanan diterima') }}</button></form>
            @endif
        </div>
        @endif

        {{-- Isi pesanan --}}
        <div class="panel-box"><h3>{{ __('Isi pesanan') }}</h3>
            @if($custom)
                <dl class="kv"><dt>{{ __('Kemasan') }}</dt><dd>{{ $det?->opsiKemasan?->nama_kemasan ?? '—' }}</dd>
                <dt>{{ __('Isi hampers') }}</dt><dd><ul style="list-style:none;display:grid;gap:4px">@foreach($det?->detailIsiCustom ?? [] as $i)<li>{{ $i->opsiHadiah->nama }} × {{ $i->jumlah }}</li>@endforeach</ul></dd>
                <dt>{{ __('Jumlah hampers') }}</dt><dd>{{ $det?->jumlah }}</dd></dl>
            @else
                <dl class="kv"><dt>{{ __('Produk') }}</dt><dd>{{ $det?->produk?->nama_produk }}</dd><dt>{{ __('Jumlah hampers') }}</dt><dd>{{ $det?->jumlah }}</dd><dt>{{ __('Harga satuan') }}</dt><dd>@rp($det?->harga_satuan)</dd></dl>
            @endif
        </div>
    </div>

    <aside>
        <div class="panel-box">
            <h3>{{ __('Penerima') }}</h3>
            <dl class="kv"><dt>{{ __('Nama') }}</dt><dd>{{ $p->nama_penerima }}</dd><dt>{{ __('Telepon') }}</dt><dd>{{ $p->no_telepon_penerima ?: '—' }}</dd><dt>{{ __('Alamat') }}</dt><dd>{{ $p->alamat_pengiriman }}</dd>
            @if($p->tanggal_dibutuhkan)<dt>{{ __('Dibutuhkan') }}</dt><dd>{{ $p->tanggal_dibutuhkan->translatedFormat('d F Y') }}</dd>@endif
            @if($p->kategoriEvent)<dt>{{ __('Perayaan') }}</dt><dd>{{ $p->kategoriEvent->nama_kategori }}</dd>@endif
            @if($p->catatan)<dt>{{ __('Catatan') }}</dt><dd>{{ $p->catatan }}</dd>@endif</dl>
            @if($p->kartuUcapan)<div class="bank" style="margin-top:16px"><small>{{ __('KARTU UCAPAN') }}</small><br><i>"{{ $p->kartuUcapan->isi_ucapan }}"</i><br><small>{{ __('Untuk') }} {{ $p->kartuUcapan->nama_penerima }} · {{ __('Dari') }} {{ $p->kartuUcapan->nama_pengirim }}</small></div>@endif
        </div>
        <div class="panel-box">
            <h3>{{ __('Jejak status') }}</h3>
            <ul class="timeline" style="margin-top:14px">@foreach($p->riwayatStatus->sortByDesc('id') as $r)<li><b>{{ __($r->status) }}</b><small>{{ __(ucfirst($r->jenis_status)) }} · {{ $r->created_at?->translatedFormat('d M Y, H:i') }}</small>@if($r->keterangan)<p>{{ $r->keterangan }}</p>@endif</li>@endforeach</ul>
        </div>
        @if($custom && $s === 'Diajukan')<a href="{{ route('pesanan.edit', $p) }}" class="btn btn-line btn-block" style="margin-bottom:12px"><x-icon n="edit"/> {{ __('Ubah detail permintaan') }}</a>@endif
        @if($canCancel)
        <form method="POST" action="{{ route('pesanan.batal', $p) }}" data-confirm="{{ __('Batalkan pesanan ini?') }}" data-confirm-text="{{ __('Tindakan ini tidak dapat dibatalkan.') }}" data-confirm-ok="{{ __('Ya, batalkan') }}" data-reason-name="alasan" data-reason-label="{{ __('Alasan pembatalan (opsional)') }}">@csrf<button class="btn btn-ghost btn-block">{{ __('Batalkan pesanan') }}</button></form>
        @elseif(! in_array($s, ['Selesai','Dibatalkan']))<p class="pill-note">{{ __('Pembatalan tidak tersedia setelah pesanan disetujui.') }}</p>@endif
    </aside>
    </div>
</div></section>
@endsection
