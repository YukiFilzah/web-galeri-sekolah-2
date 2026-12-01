@extends('layouts.admin')
@section('title', 'Pengaturan')
@section('content')
<h2 class="mb-4">Pengaturan Website</h2>
<form method="post" action="{{ route('admin.settings.save') }}" style="max-width:720px">
    @csrf
    @foreach ($fields as $key => [$label, $type])
        <div class="mb-3">
            <label class="form-label">{{ $label }}</label>
            @if ($type === 'textarea')
                <textarea name="{{ $key }}" rows="3" class="form-control">{{ old($key, $values[$key] ?? '') }}</textarea>
            @else
                <input type="{{ $type }}" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}" class="form-control @error($key) is-invalid @enderror">
                @error($key)<div class="invalid-feedback">{{ $message }}</div>@enderror
            @endif
        </div>
    @endforeach
    <button class="btn btn-primary">Simpan Pengaturan</button>
</form>
@endsection
