@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<h2 class="mb-4">Dashboard</h2>
<div class="row g-3 mb-4">
    @foreach ($stats as [$label, $n, $icon])
        <div class="col-6 col-lg"><div class="card shadow-sm"><div class="card-body">
            <i class="bi bi-{{ $icon }} fs-3 text-primary"></i><div class="fs-3 fw-bold">{{ $n }}</div><div class="text-muted">{{ $label }}</div>
        </div></div></div>
    @endforeach
</div>
<div class="row g-4">
    <div class="col-lg-6">
        <h5>Foto terbaru</h5>
        <div class="row g-2">
            @forelse ($latest as $p)<div class="col-4"><img src="{{ $p->url }}" class="img-fluid rounded" style="aspect-ratio:1;object-fit:cover;width:100%" alt=""></div>
            @empty <p class="text-muted">Belum ada foto.</p>@endforelse
        </div>
    </div>
    <div class="col-lg-6">
        <h5>Aktivitas terakhir</h5>
        <ul class="list-group">
            @forelse ($logs as $l)
                <li class="list-group-item small">{{ $l->description }}<br><span class="text-muted">{{ $l->user?->name ?? '-' }} &middot; {{ $l->created_at->diffForHumans() }}</span></li>
            @empty <li class="list-group-item text-muted">Belum ada aktivitas.</li>@endforelse
        </ul>
    </div>
</div>
@endsection
