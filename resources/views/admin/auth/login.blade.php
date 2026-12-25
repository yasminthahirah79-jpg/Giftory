@extends('layouts.auth', ['art' => 'hero.jpg'])
@section('title', __('Masuk admin'))
@section('content')
<p class="eyebrow">GIFTORY / ADMIN</p>
<h1>{{ __('Masuk ke') }} <em>workspace.</em></h1>
<p>{{ __('Halaman khusus admin. Tidak ada pendaftaran admin publik.') }}</p>
<form method="POST" action="{{ route('admin.login') }}" novalidate>
    @csrf
        <div class="field @error('email') has-error @enderror"><label for="email">{{ __('Email admin') }}</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>@error('email')<p class="err">{{ $message }}</p>@enderror</div>
    <div class="field @error('password') has-error @enderror"><label for="password">Password</label>
                <div class="pw"><input id="password" type="password" name="password" required>
        <button type="button" onclick="var i=this.previousElementSibling;i.type=i.type==='password'?'text':'password'" aria-label="{{ __('Tampilkan password') }}"><x-icon n="eye"/></button></div>@error('password')<p class="err">{{ $message }}</p>@enderror</div>
    <button class="btn btn-primary btn-block" type="submit">{{ __('Masuk sebagai admin') }} <x-icon n="arrow"/></button>
</form>
<p style="font-size:.8rem;color:var(--muted);margin-top:20px">{{ __('Akses hanya untuk akun dengan peran admin. Pelanggan yang membuka halaman admin menerima 403.') }}</p>
<p class="auth-switch"><a href="{{ route('home') }}" class="link">{{ __('Kembali ke toko') }}</a></p>
@endsection
