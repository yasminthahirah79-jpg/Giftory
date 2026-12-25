@extends('layouts.auth')
@section('title', __('Masuk'))
@section('content')
<p class="eyebrow">GIFTORY</p>
<h1>{{ __('Selamat datang') }} <em>{{ __('kembali.') }}</em></h1>
<p>{{ __('Masuk untuk melanjutkan cerita hadiahmu.') }}</p>

<form method="POST" action="{{ route('login') }}" novalidate>
    @csrf
    <div class="field @error('email') has-error @enderror"><label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
        @error('email')<p class="err">{{ $message }}</p>@enderror</div>
    <div class="field @error('password') has-error @enderror"><label for="password">Password</label>
        <div class="pw"><input id="password" type="password" name="password" required autocomplete="current-password">
        <button type="button" onclick="var i=this.previousElementSibling;i.type=i.type==='password'?'text':'password'" aria-label="{{ __('Tampilkan password') }}"><x-icon n="eye"/></button></div>
        @error('password')<p class="err">{{ $message }}</p>@enderror</div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin:-4px 0 22px;font-size:.88rem">
        <label class="check"><input type="checkbox" name="remember" value="1"> {{ __('Ingat saya') }}</label>
        <a href="{{ route('password.request') }}" class="link">{{ __('Lupa password?') }}</a>
    </div>
    <button type="submit" class="btn btn-primary btn-block">{{ __('Masuk') }} <x-icon n="arrow"/></button>
</form>
<p class="auth-switch">{{ __('Belum punya akun?') }} <a href="{{ route('register') }}" class="link">{{ __('Daftar') }}</a></p>
<p style="font-size:.78rem;color:var(--muted);text-align:center;margin-top:18px">{{ __('Akun admin diarahkan ke Dashboard Admin dan tidak dapat menggunakan fitur khusus pelanggan.') }}</p>
@endsection