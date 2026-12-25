@extends('layouts.auth', ['art' => 'auth-register.jpg'])
@section('title', __('Buat akun'))
@section('content')
<p class="eyebrow">GIFTORY</p>
<h1>{{ __('Buat akun') }} <em>Giftory</em></h1>
<p>{{ __('Simpan detailmu dan kirim kebahagiaan dengan lebih mudah.') }}</p>
<form method="POST" action="{{ route('register') }}" novalidate>
    @csrf
    <div class="field @error('name') has-error @enderror"><label for="name">{{ __('Nama lengkap') }}</label><input id="name" name="name" value="{{ old('name') }}" required autocomplete="name">@error('name')<p class="err">{{ $message }}</p>@enderror</div>
    <div class="field @error('no_telepon') has-error @enderror"><label for="tel">{{ __('Nomor telepon') }}</label><input id="tel" name="no_telepon" value="{{ old('no_telepon') }}" autocomplete="tel">@error('no_telepon')<p class="err">{{ $message }}</p>@enderror</div>
    <div class="field @error('email') has-error @enderror"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">@error('email')<p class="err">{{ $message }}</p>@enderror</div>
    <div class="field @error('password') has-error @enderror"><label for="password">Password</label><input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">@error('password')<p class="err">{{ $message }}</p>@enderror</div>
    <div class="field"><label for="pc">{{ __('Konfirmasi password') }}</label><input id="pc" type="password" name="password_confirmation" required autocomplete="new-password"></div>
    <p style="font-size:.8rem;color:var(--muted);margin:-4px 0 20px">{{ __('Dengan mendaftar, kamu menyetujui syarat dan kebijakan privasi Giftory.') }}</p>
    <button type="submit" class="btn btn-primary btn-block">{{ __('Buat akun') }} <x-icon n="arrow"/></button>
</form>
<p class="auth-switch">{{ __('Sudah punya akun?') }} <a href="{{ route('login') }}" class="link">{{ __('Masuk') }}</a></p>
@endsection