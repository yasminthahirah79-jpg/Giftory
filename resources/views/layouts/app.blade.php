<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('partials.head')
    <title>@yield('title', 'Giftory') — Giftory</title>
    <meta name="description" content="@yield('desc', __('Hampers premium untuk setiap perayaan. Dikurasi dengan hati, dirangkai untuk setiap momen.'))">
</head>
<body class="@yield('body')">
<header class="site-header" id="hdr">
    <div class="container nav">
        <a href="{{ route('home') }}" class="brand" aria-label="Giftory">giftory<i>.</i></a>
        <nav class="nav-links" aria-label="Main">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">{{ __('Beranda') }}</a>
            <a href="{{ route('koleksi.index') }}" class="{{ request()->routeIs('koleksi.*','perayaan.*') ? 'active' : '' }}">{{ __('Koleksi') }}</a>
            <a href="{{ route('custom.create') }}" class="{{ request()->routeIs('custom.*') ? 'active' : '' }}">{{ __('Custom hampers') }}</a>
            <a href="{{ route('pesanan.index') }}" class="{{ request()->routeIs('pesanan.*') ? 'active' : '' }}">{{ __('Pesanan saya') }}</a>
        </nav>
        <div class="nav-actions">
            <x-lang-toggle/>
            <x-theme-toggle/>
            @auth
                <div class="dd" data-dd>
                    <button type="button" class="ibtn" data-dd-btn aria-label="{{ __('Akun saya') }}"><x-icon n="user"/></button>
                    <div class="dd-menu">
                        <div class="who"><b>{{ auth()->user()->name }}</b>{{ auth()->user()->email }}</div>
                        <div class="sep"></div>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"><x-icon n="grid"/> {{ __('Dashboard admin') }}</a>
                        @else
                            <a href="{{ route('profil.edit') }}"><x-icon n="user"/> {{ __('Profil saya') }}</a>
                            <a href="{{ route('pesanan.index') }}"><x-icon n="bag"/> {{ __('Pesanan saya') }}</a>
                        @endif
                        <div class="sep"></div>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"><x-icon n="logout"/> {{ __('Keluar') }}</button></form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm" style="margin-left:6px">{{ __('Masuk') }}</a>
            @endauth
            <button type="button" class="ibtn burger" data-drawer-open aria-label="Menu"><x-icon n="menu"/></button>
        </div>
    </div>
</header>

<div class="drawer" id="drawer">
    <div class="scrim" data-drawer-close></div>
    <div class="panel">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
            <a href="{{ route('home') }}" class="brand" style="font-size:1.7rem">giftory<i>.</i></a>
            <button type="button" class="ibtn" data-drawer-close aria-label="{{ __('Tutup') }}"><x-icon n="x"/></button>
        </div>
        <a class="l" href="{{ route('home') }}">{{ __('Beranda') }}</a>
        <a class="l" href="{{ route('koleksi.index') }}">{{ __('Koleksi') }}</a>
        <a class="l" href="{{ route('custom.create') }}">{{ __('Custom hampers') }}</a>
        <a class="l" href="{{ route('pesanan.index') }}">{{ __('Pesanan saya') }}</a>
        @auth<a class="l" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('profil.edit') }}">{{ auth()->user()->isAdmin() ? __('Dashboard admin') : __('Profil saya') }}</a>@else<a class="l" href="{{ route('login') }}">{{ __('Masuk') }}</a>@endauth
        <div class="row"><x-lang-toggle :up="true"/><x-theme-toggle/></div>
    </div>
</div>

<main id="main">@yield('content')</main>

<footer class="site-footer">
    <div class="container">
        <div style="display:flex;flex-direction:column;align-items:center;text-align:center;padding-bottom:56px;border-bottom:1px solid rgba(255,255,255,.12)">
            <a href="{{ route('home') }}" class="brand">giftory<i></i></a>
            <p class="small" style="margin:18px auto 0;max-width:30rem;text-align:center">{{ __('Hadiah kecil, cerita yang besar.') }} {{ __('Hampers premium untuk setiap perayaan, dikurasi dengan hati.') }}</p>
        </div>
        <div class="foot-bottom">
            <span>© 2026 Giftory · {{ __('Dirangkai dengan sepenuh hati') }}</span>
            <span>THE ART OF THOUGHTFUL GIVING</span>
        </div>
    </div>
</footer>
@include('partials.flash')
<script src="{{ asset('js/giftory.js') }}?v={{ filemtime(public_path('js/giftory.js')) }}" defer></script>
</body>
</html>
