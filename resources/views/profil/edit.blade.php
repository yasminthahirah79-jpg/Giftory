@extends('layouts.app')
@section('title', __('Akun saya'))
@section('content')
<section class="page-hero"><div class="container"><p class="eyebrow">{{ __('AKUN SAYA') }}</p><h1>{{ __('Halo,') }} <em>{{ \Illuminate\Support\Str::before($user->name,' ') }}</em></h1></div></section>
<section class="section" style="padding-top:30px"><div class="container" style="max-width:900px">
    <div class="stats"><div class="stat"><div class="l">{{ __('Total pesanan') }}</div><div class="v">{{ $ringkas['total'] }}</div></div><div class="stat em"><div class="l">{{ __('Aktif') }}</div><div class="v">{{ $ringkas['aktif'] }}</div></div><div class="stat rg"><div class="l">{{ __('Selesai') }}</div><div class="v">{{ $ringkas['selesai'] }}</div></div></div>
    <form method="POST" action="{{ route('profil.update') }}" class="panel-box">@csrf @method('PUT')
        <h3>{{ __('Informasi pribadi') }}</h3><br>
        <div class="row2"><div class="field"><label>{{ __('Nama lengkap') }}</label><input name="name" value="{{ old('name',$user->name) }}" required>@error('name')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email',$user->email) }}" required>@error('email')<div class="err">{{ $message }}</div>@enderror</div></div>
        <div class="field"><label>{{ __('Nomor telepon') }}</label><input name="no_telepon" value="{{ old('no_telepon',$user->no_telepon) }}">@error('no_telepon')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="field"><label>{{ __('Alamat utama') }}</label><textarea name="alamat">{{ old('alamat',$user->alamat) }}</textarea></div>
        <button class="btn btn-primary">{{ __('Simpan perubahan') }}</button>
    </form>
    <form method="POST" action="{{ route('profil.password') }}" class="panel-box">@csrf @method('PUT')
        <h3>{{ __('Keamanan akun') }}</h3><br>
        <div class="field"><label>{{ __('Kata sandi saat ini') }}</label><input type="password" name="password_lama" autocomplete="current-password" required>@error('password_lama','password')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="row2"><div class="field"><label>{{ __('Kata sandi baru') }}</label><input type="password" name="password" autocomplete="new-password" required>@error('password')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="field"><label>{{ __('Ulangi kata sandi baru') }}</label><input type="password" name="password_confirmation" autocomplete="new-password" required></div></div>
        <button class="btn btn-line">{{ __('Ubah kata sandi') }}</button>
    </form>
    <div class="actions-bar" style="margin-top:26px"><a class="btn btn-ghost" href="{{ route('pesanan.index') }}">{{ __('Riwayat pesanan') }}</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-ghost"><x-icon n="logout"/> {{ __('Keluar dari akun') }}</button></form></div>
</div></section>
@endsection
