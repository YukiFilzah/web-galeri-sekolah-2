@extends('layouts.admin')
@section('title', $cfg['title'])
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">{{ $cfg['title'] }}</h2>
    @unless ($cfg['no_create'] ?? false)
        <a href="{{ route('admin.crud.create', $resource) }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
    @endunless
</div>
<form method="get" class="mb-3 d-flex gap-2" style="max-width:420px">
    <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari...">
    <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
</form>
<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead><tr>@foreach ($cfg['columns'] as $label)<th>{{ $label }}</th>@endforeach<th style="width:140px"></th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            @foreach ($cfg['columns'] as $col => $label)
                @php $v = data_get($item, $col); @endphp
                <td>
                    @if (in_array($col, ['image', 'cover'], true))
                        @if ($v)<img src="{{ asset('storage/'.$v) }}" height="44" class="rounded" alt="">@endif
                    @elseif (is_bool($v))
                        <span class="badge text-bg-{{ $v ? 'success' : 'secondary' }}">{{ $v ? 'Ya' : 'Tidak' }}</span>
                    @elseif ($v instanceof \DateTimeInterface)
                        {{ $v->format('d M Y') }}
                    @else
                        {{ \Illuminate\Support\Str::limit((string) $v, 60) }}
                    @endif
                </td>
            @endforeach
            <td class="text-end">
                <a href="{{ route('admin.crud.edit', [$resource, $item->id]) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                @if (auth()->user()->role !== 'editor')
                    <form method="post" action="{{ route('admin.crud.destroy', [$resource, $item->id]) }}" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="{{ count($cfg['columns']) + 1 }}" class="text-center text-muted py-4">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $items->links() }}
@endsection
