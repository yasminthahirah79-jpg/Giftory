<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>@include('partials.head')<title>@yield('title') — Giftory Admin</title><meta name="robots" content="noindex"></head>
<body>
@php
    $n = fn ($q) => $q;
    $cnt = [
        'permintaan' => \App\Models\Pesanan::where('jenis_pesanan','custom')->whereIn('status',['Diajukan','Ditinjau'])->count(),
        'penawaran' => \App\Models\Pesanan::where('jenis_pesanan','custom')->where('status','Menunggu Persetujuan')->count(),
        'verifikasi' => \App\Models\Pembayaran::where('status_pembayaran','Menunggu Verifikasi')->count(),
    ];
    $menu = [
        ['admin.dashboard', 'chart', 'Ringkasan', 'admin.dashboard'],
        ['admin.produk.index', 'gift', 'Katalog hampers', 'admin.produk.*'],
        ['admin.kategori.index', 'tag', 'Kategori perayaan', 'admin.kategori.*'],
        ['admin.hadiah.index', 'layers', 'Isi & kemasan', 'admin.hadiah.*|admin.kemasan.*'],
        ['admin.permintaan.index', 'mail', 'Permintaan custom', 'admin.permintaan.*', $cnt['permintaan']],
        ['admin.penawaran.index', 'edit', 'Penawaran', 'admin.penawaran.*', $cnt['penawaran']],
        ['admin.pembayaran.index', 'wallet', 'Verifikasi pembayaran', 'admin.pembayaran.*', $cnt['verifikasi']],
        ['admin.produksi.index', 'box', 'Produksi', 'admin.produksi.*'],
        ['admin.pengiriman.index', 'truck', 'Pengiriman', 'admin.pengiriman.*'],
        ['admin.pesanan.index', 'list', 'Semua pesanan', 'admin.pesanan.*'],
    ];
@endphp
<div class="adm">
    <aside class="adm-side" id="admside">
        <a href="{{ route('admin.dashboard') }}" class="brand">giftory<i>.</i></a>
        <small>WORKSPACE / ADMIN</small>
        @foreach($menu as $m)
            <a href="{{ route($m[0]) }}" class="{{ request()->routeIs(...explode('|', $m[3])) ? 'on' : '' }}"><x-icon :n="$m[1]"/> {{ __($m[2]) }} @if(($m[4] ?? 0) > 0)<span class="n">{{ $m[4] }}</span>@endif</a>
        @endforeach
        <div class="bottom">
            <a href="{{ route('home') }}"><x-icon n="home"/> {{ __('Lihat toko') }}</a>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit" style="width:100%;display:flex;align-items:center;gap:12px;padding:11px 12px;font-size:.88rem;color:#d9cfe0;text-align:left"><x-icon n="logout"/> {{ __('Keluar') }}</button></form>
        </div>
    </aside>
    <div class="adm-main">
        <div class="adm-bar">
            <div style="display:flex;align-items:center;gap:10px">
                <button type="button" class="ibtn adm-burger" data-adm-toggle aria-label="Menu"><x-icon n="menu"/></button>
                <div><p class="eyebrow">@yield('crumb', 'GIFTORY / ADMIN')</p><h1>@yield('heading')</h1></div>
            </div>
            <div class="nav-actions"><x-lang-toggle/><x-theme-toggle/></div>
        </div>
        <div class="adm-body">@yield('content')</div>
        <div class="foot-bottom" style="padding:18px clamp(20px,3vw,40px);border-top:1px solid var(--line);color:var(--muted)"><span>Giftory Admin · {{ __('Akses terbatas') }}</span><span>© 2026 Giftory · {{ __('Dirangkai dengan sepenuh hati') }}</span></div>
    </div>
</div>
@include('partials.flash')
<script src="{{ asset('js/giftory.js') }}?v={{ filemtime(public_path('js/giftory.js')) }}" defer></script>
</body>
</html>
