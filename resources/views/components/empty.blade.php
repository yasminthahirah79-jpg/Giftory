@props(['icon' => 'gift', 'title', 'text' => null])
<div class="empty rv">
    <x-icon :n="$icon"/>
    <h3>{{ $title }}</h3>
    @if($text)<p>{{ $text }}</p>@endif
    {{ $slot }}
</div>
