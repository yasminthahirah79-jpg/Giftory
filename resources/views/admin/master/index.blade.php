@extends('layouts.admin')
@section('title', __($meta['judul']))
@section('heading', __($meta['judul']))
@section('content')
@if(isset($meta['tab']))<div class="tabs-nav"><a href="{{ route('admin.hadiah.index') }}" class="{{ $meta['tab']==='hadiah'?'on':'' }}">{{ __('Isi hampers') }}</a><a href="{{ route('admin.kemasan.index') }}" class="{{ $meta['tab']==='kemasan'?'on':'' }}">{{ __('Kemasan') }}</a></div>@endif
<div class="actions-bar" style="justify-content:space-between;margin-bottom:18px">
    <form method="GET" class="inline-form"><input class="input" style="width:260px" name="q" value="{{ $q }}" placeholder="{{ __('Cari…') }}"><button class="btn btn-line btn-sm">{{ __('Cari') }}</button></form>
    <a href="{{ route($meta['route'].'.create') }}" class="btn btn-primary btn-sm"><x-icon n="plus" style="width:14px;height:14px"/> {{ __('Tambah baru') }}</a>
</div>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th></th>@foreach($meta['kolom'] as $c)<th>{{ __($c[0]) }}</th>@endforeach<th></th></tr></thead><tbody>
@forelse($items as $it)
<tr>
    <td><img class="thumb" src="{{ \App\Support\Img::url($meta['gambarFolder'], $it->{$meta['gambarNama']}, $it->gambar) }}" alt=""></td>
    @foreach($meta['kolom'] as $c)
        @php($v = data_get($it, $c[1]))
        <td>@switch($c[2] ?? null)
            @case('rupiah') @rp($v) @break
            @case('aktif') <x-badge :s="$v ? 'Aktif' : 'Nonaktif'"/> @break
            @case('ringkas') {{ \Illuminate\Support\Str::limit($v, 60) }} @break
            @default {{ $v ?? '—' }}
        @endswitch</td>
    @endforeach
    <td><div class="acts"><a class="ibtn" href="{{ route($meta['route'].'.edit', $it->{$meta['pk']}) }}" aria-label="{{ __('Ubah') }}"><x-icon n="edit"/></a>
        <form method="POST" action="{{ route($meta['route'].'.destroy', $it->{$meta['pk']}) }}" data-confirm="{{ __('Hapus data ini?') }}" data-confirm-text="{{ __('Data yang dipakai pesanan tidak dapat dihapus.') }}" data-confirm-ok="{{ __('Hapus') }}">@csrf @method('DELETE')<button class="ibtn" aria-label="{{ __('Hapus') }}"><x-icon n="trash"/></button></form></div></td>
</tr>
@empty
<tr><td colspan="{{ count($meta['kolom']) + 2 }}" style="text-align:center;padding:40px;color:var(--muted)">{{ __('Belum ada data.') }}</td></tr>
@endforelse
</tbody></table></div>
{{ $items->links() }}
@endsection
