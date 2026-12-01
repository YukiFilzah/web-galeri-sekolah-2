@extends('layouts.app')
@section('title', 'Album Kegiatan')
@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Album Kegiatan</h1>
    @include('partials.search', ['placeholder' => 'Cari album...'])
    <div class="row g-3">
        @forelse ($albums as $a)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('albums.show', $a) }}" class="text-decoration-none">
                    <div class="card h-100 shadow-sm"><img src="{{ $a->cover_url }}" loading="lazy" class="gallery-img" alt="">
                        <div class="card-body py-2"><div class="fw-semibold">{{ $a->title }}</div><small class="text-muted">{{ $a->photos_count }} foto</small></div></div>
                </a>
            </div>
        @empty
            <p class="text-muted">Belum ada album.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $albums->links() }}</div>
</div>
@endsection
