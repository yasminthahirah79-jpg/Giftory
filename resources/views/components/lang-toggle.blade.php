@props(['up' => false])
<div class="dd" data-dd>
    <button type="button" class="ibtn" data-dd-btn aria-label="{{ __('Bahasa') }}" title="{{ __('Bahasa') }}"><x-icon n="globe"/></button>
    <div class="dd-menu" @if($up) style="top:auto;bottom:calc(100% + 10px)" @endif>
        <a href="{{ route('locale', 'id') }}" class="{{ app()->getLocale() === 'id' ? 'on' : '' }}">Bahasa Indonesia @if(app()->getLocale() === 'id')<x-icon n="check" style="margin-left:auto"/>@endif</a>
        <a href="{{ route('locale', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'on' : '' }}">English @if(app()->getLocale() === 'en')<x-icon n="check" style="margin-left:auto"/>@endif</a>
    </div>
</div>
