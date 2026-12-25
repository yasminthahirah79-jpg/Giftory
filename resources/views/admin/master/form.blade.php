@extends('layouts.admin')
@section('title', __($meta['judul']))
@section('heading', ($item ? __('Ubah') : __('Tambah')).' · '.__($meta['judul']))
@section('content')
<form method="POST" enctype="multipart/form-data" class="panel-box adm-form" action="{{ $item ? route($meta['route'].'.update', $item->{$meta['pk']}) : route($meta['route'].'.store') }}">
    @csrf @if($item) @method('PUT') @endif
    @foreach($meta['field'] as $f)
        @php($val = old($f['name'], $item?->{$f['name']} ?? ($f['type']==='checkbox' ? true : '')))
        <div class="field {{ $errors->has($f['name']) ? 'has-error' : '' }}">
        @if($f['type']==='checkbox')
            <label class="switch"><input type="checkbox" name="{{ $f['name'] }}" value="1" @checked($val)> {{ __($f['label']) }}</label>
        @else
            <label>{{ __($f['label']) }}</label>
            @switch($f['type'])
                @case('textarea') <textarea name="{{ $f['name'] }}">{{ $val }}</textarea> @break
                @case('number') <input type="number" step="1" min="0" name="{{ $f['name'] }}" value="{{ $val !== '' ? (int) $val : '' }}"> @break
                @case('select') <select name="{{ $f['name'] }}"><option value="">—</option>@foreach($f['options'] as $k=>$l)<option value="{{ $k }}" @selected((string)$val === (string)$k)>{{ $l }}</option>@endforeach</select> @break
                @case('file')
                    @if($item)<img class="thumb" style="width:90px;height:110px;object-fit:cover;margin-bottom:10px;border-radius:12px" src="{{ \App\Support\Img::url($meta['gambarFolder'], $item->{$meta['gambarNama']}, $item->gambar) }}" alt=""><br>@endif
                    <input type="file" name="{{ $f['name'] }}" accept=".jpg,.jpeg,.png,.webp"> @break
                @default <input type="text" name="{{ $f['name'] }}" value="{{ $val }}">
            @endswitch
        @endif
        @if(!empty($f['hint']))<div class="hint">{{ __($f['hint']) }}</div>@endif
        @error($f['name'])<div class="err">{{ $message }}</div>@enderror
        </div>
    @endforeach
    <div class="actions-bar"><button class="btn btn-primary">{{ __('Simpan') }}</button><a class="btn btn-ghost" href="{{ route($meta['route'].'.index') }}">{{ __('Batal') }}</a></div>
</form>
@endsection
