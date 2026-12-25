@extends('layouts.admin')
@section('title', __('Produksi'))
@section('heading', __('Produksi'))
@section('content')
<p class="pill-note" style="margin:0 0 18px">{{ __('Produksi hanya dapat dimulai setelah pembayaran diverifikasi.') }}</p>
<div class="kan">
    <div class="kan-col"><h3>{{ __('Siap diproduksi') }} <span>{{ $siap->count() + $menungguBayar->count() }}</span></h3>
        @foreach($siap as $p)<div class="kan-card"><b>{{ $p->kode }}</b><small>{{ $p->user->name }} · {{ $p->jenis_pesanan }}</small><form method="POST" action="{{ route('admin.produksi.mulai',$p) }}">@csrf<button class="btn btn-primary btn-sm">{{ __('Mulai produksi') }}</button></form></div>@endforeach
        @foreach($menungguBayar as $p)<div class="kan-card" style="opacity:.75"><b>{{ $p->kode }}</b><small>{{ $p->user->name }} · <x-badge :s="$p->status_bayar"/></small><button class="btn btn-line btn-sm" disabled>{{ __('Menunggu pembayaran terverifikasi') }}</button></div>@endforeach
        @if(!$siap->count() && !$menungguBayar->count())<p class="pill-note">{{ __('Kosong.') }}</p>@endif</div>
    <div class="kan-col"><h3>{{ __('Diproduksi') }} <span>{{ $proses->count() }}</span></h3>
        @forelse($proses as $p)<div class="kan-card"><b>{{ $p->kode }}</b><small>{{ $p->user->name }}</small><form method="POST" action="{{ route('admin.produksi.siap',$p) }}">@csrf<button class="btn btn-emerald btn-sm">{{ __('Tandai siap dikirim') }}</button></form></div>@empty<p class="pill-note">{{ __('Kosong.') }}</p>@endforelse</div>
    <div class="kan-col"><h3>{{ __('Siap dikirim') }} <span>{{ \App\Models\Pesanan::where('status','Siap Dikirim')->count() }}</span></h3>
        @forelse(\App\Models\Pesanan::with('user')->where('status','Siap Dikirim')->latest('id_pesanan')->get() as $p)<div class="kan-card"><b>{{ $p->kode }}</b><small>{{ $p->user->name }}</small><a class="btn btn-line btn-sm" href="{{ route('admin.pengiriman.index') }}">{{ __('Atur pengiriman') }}</a></div>@empty<p class="pill-note">{{ __('Kosong.') }}</p>@endforelse</div>
</div>
@endsection
