@props(['p'])
<div class="trio">
    <div><small>{{ __('PESANAN') }}</small><x-badge :s="$p->status"/></div>
    <div><small>{{ __('PEMBAYARAN') }}</small><x-badge :s="$p->status_bayar"/></div>
    <div><small>{{ __('PENGIRIMAN') }}</small><x-badge :s="$p->status_kirim"/></div>
</div>
