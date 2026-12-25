<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>@include('partials.head')<title>@yield('title') — Giftory</title></head>
<body>
<div class="auth">
    <aside class="auth-art">
        <img src="{{ asset('images/'.($art ?? 'auth.jpg')) }}" alt="{{ __('Hampers Giftory dalam kotak eggplant dengan pita emas') }}">
        <a href="{{ route('home') }}" class="brand" style="color:#fff">giftory<i>.</i></a>
        <div>
            <p class="eyebrow" style="color:#e7c9c4">THE ART OF THOUGHTFUL GIVING</p>
            <h2>{{ __('Hadiah pertama dimulai') }}<br>{{ __('dari sebuah') }} <em>{{ __('perhatian.') }}</em></h2>
            <p>{{ __('Setiap hadiah, sebuah cerita. Dikurasi dengan hati, dirangkai untuk setiap momen.') }}</p>
        </div>
    </aside>
    <section class="auth-form">
        <div class="auth-top"><x-lang-toggle/><x-theme-toggle/></div>
        <div class="auth-box">@yield('content')</div>
    </section>
</div>
@include('partials.flash')
<script src="{{ asset('js/giftory.js') }}?v={{ filemtime(public_path('js/giftory.js')) }}" defer></script>
</body>
</html>