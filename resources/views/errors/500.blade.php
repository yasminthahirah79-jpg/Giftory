@extends('layouts.app')
@section('title', '500')
@section('content')
<div class="err-page"><div>
    <h1>500</h1>
    <h2 style="font-size:2.2rem;margin:10px 0 8px">@if(500 == 403){{ __('Akses ditolak') }}@elseif(500 == 404){{ __('Halaman tidak ditemukan') }}@elseif(500 == 419){{ __('Sesi berakhir') }}@else{{ __('Terjadi kesalahan') }}@endif</h2>
    <p style="color:var(--muted);max-width:28rem;margin:0 auto 26px">@if(500 == 403){{ __('Akun pelanggan tidak dapat membuka halaman admin. Gunakan akun dengan peran yang sesuai.') }}@elseif(500 == 404){{ __('Halaman yang kamu cari tidak ada atau sudah dipindahkan.') }}@elseif(500 == 419){{ __('Muat ulang halaman lalu coba lagi.') }}@else{{ __('Coba lagi sebentar lagi.') }}@endif</p>
    <a href="{{ route('home') }}" class="btn btn-primary">{{ __('Kembali ke beranda') }}</a>
</div></div>
@endsection
