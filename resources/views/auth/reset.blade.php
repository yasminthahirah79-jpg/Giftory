@extends('layouts.auth')
@section('title', __('Atur ulang password'))
@section('content')
<p class="eyebrow">GIFTORY</p>
<h1>{{ __('Atur ulang') }} <em>password</em></h1>
<p>{{ __('Pilih password baru untuk akunmu.') }}</p>
<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="field @error('email') has-error @enderror"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $email) }}" required>@error('email')<p class="err">{{ $message }}</p>@enderror</div>
    <div class="field @error('password') has-error @enderror"><label for="password">{{ __('Password baru') }}</label><input id="password" type="password" name="password" required minlength="8">@error('password')<p class="err">{{ $message }}</p>@enderror</div>
    <div class="field"><label for="pc">{{ __('Konfirmasi password baru') }}</label><input id="pc" type="password" name="password_confirmation" required></div>
    <button class="btn btn-primary btn-block" type="submit">{{ __('Simpan password') }}</button>
</form>
@endsection
