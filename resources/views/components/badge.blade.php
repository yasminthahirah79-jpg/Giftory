@props(['s'])
@php
$map = ['Diajukan'=>'info','Ditinjau'=>'info','Menunggu Persetujuan'=>'warn','Disetujui'=>'ok','Diproduksi'=>'info','Siap Dikirim'=>'info','Dikirim'=>'warn','Selesai'=>'ok','Dibatalkan'=>'bad',
 'Menunggu Pembayaran'=>'mute','Menunggu Verifikasi'=>'warn','Berhasil'=>'ok','Ditolak'=>'bad','Belum ada tagihan'=>'mute',
 'Belum dikirim'=>'mute','Disiapkan'=>'info','Diterima'=>'ok','Aktif'=>'ok','Nonaktif'=>'mute'];
@endphp
<span {{ $attributes->merge(['class' => 'badge '.($map[$s] ?? 'mute')]) }}>{{ __($s) }}</span>
