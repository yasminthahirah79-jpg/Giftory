@extends('layouts.auth')
@section('title', __('Lupa password'))
@section('content')
<p class="eyebrow">GIFTORY</p>
<h1>{{ __('Lupa') }} <em>password?</em></h1>
<p>{{ __('Masukkan email akunmu. Kami akan mengirim tautan untuk mengatur ulang password.') }}</p>
<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="field @error('email') has-error @enderror"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>@error('email')<p class="err">{{ $message }}</p>@enderror</div>
    <button class="btn btn-primary btn-block" type="submit">{{ __('Kirim tautan reset') }} <x-icon n="arrow"/></button>
</form>
<p class="auth-switch"><a href="{{ route('login') }}" class="link">{{ __('Kembali ke masuk') }}</a></p>
@endsection
