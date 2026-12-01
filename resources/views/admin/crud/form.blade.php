@extends('layouts.admin')
@section('title', $cfg['title'])
@section('content')
<h2 class="mb-4">{{ $item->exists ? 'Edit' : 'Tambah' }} {{ $cfg['title'] }}</h2>
<form method="post" enctype="multipart/form-data" style="max-width:720px"
      action="{{ $item->exists ? route('admin.crud.update', [$resource, $item->id]) : route('admin.crud.store', $resource) }}">
    @csrf
    @if ($item->exists) @method('PUT') @endif

    @foreach ($cfg['fields'] as $name => $f)
        @php
            $type = $f['type'] ?? 'text';
            $val = old($name, $item->exists ? $item->$name : ($f['default'] ?? null));
            if ($val instanceof \DateTimeInterface) $val = $val->format('Y-m-d');
        @endphp
        <div class="mb-3">
            @if ($type !== 'checkbox')<label class="form-label">{{ $f['label'] }}</label>@endif

            @if ($type === 'textarea')
                <textarea name="{{ $name }}" rows="{{ $f['rows'] ?? 4 }}" class="form-control @error($name) is-invalid @enderror">{{ $val }}</textarea>

            @elseif ($type === 'select')
                @php $opts = isset($f['relation']) ? $f['relation'][0]::orderBy($f['relation'][1])->pluck($f['relation'][1], 'id') : $f['options']; @endphp
                <select name="{{ $name }}" class="form-select @error($name) is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach ($opts as $k => $label)<option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $label }}</option>@endforeach
                </select>

            @elseif ($type === 'image')
                @if ($item->exists && $item->$name)<div class="mb-2"><img src="{{ asset('storage/'.$item->$name) }}" height="100" class="rounded" alt=""></div>@endif
                <input type="file" name="{{ $name }}" accept="image/*" class="form-control @error($name) is-invalid @enderror">
                <div class="form-text">JPG/PNG/WebP, maks 8 MB. Otomatis dikompres.</div>

            @elseif ($type === 'checkbox')
                <div class="form-check">
                    <input type="checkbox" name="{{ $name }}" value="1" id="f_{{ $name }}" class="form-check-input" @checked($val)>
                    <label for="f_{{ $name }}" class="form-check-label">{{ $f['label'] }}</label>
                </div>

            @elseif ($type === 'password')
                <input type="password" name="{{ $name }}" autocomplete="new-password" class="form-control @error($name) is-invalid @enderror">

            @else
                <input type="{{ $type }}" name="{{ $name }}" value="{{ $val }}" class="form-control @error($name) is-invalid @enderror">
            @endif

            @error($name)<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
    @endforeach

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.crud.index', $resource) }}" class="btn btn-link">Batal</a>
</form>
@endsection
