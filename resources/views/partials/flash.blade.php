<div class="toasts" id="toasts" aria-live="polite">
    @if(session('success'))<div class="toast"><x-icon n="check"/><div>{{ session('success') }}</div></div>@endif
    @if(session('error'))<div class="toast error"><x-icon n="x"/><div>{{ session('error') }}</div></div>@endif
    @if($errors->any() && ! $errors->hasBag('password') && request()->routeIs('pesan.*','custom.*','pesanan.*','pembayaran.*','admin.*','profil.*'))
        <div class="toast error"><x-icon n="x"/><div>{{ __('Periksa kembali isianmu.') }}</div></div>
    @endif
</div>
<div class="modal" id="confirm" role="dialog" aria-modal="true" aria-labelledby="cf-title">
    <div class="scrim" data-close></div>
    <div class="box">
        <h3 id="cf-title"></h3><p id="cf-text"></p>
        <div id="cf-extra" style="text-align:left;margin-bottom:22px"></div>
        <div class="acts"><button type="button" class="btn btn-line btn-sm" data-close>{{ __('Kembali') }}</button><button type="button" class="btn btn-primary btn-sm" id="cf-ok"></button></div>
    </div>
</div>
<div class="pageload" id="pageload"></div>
