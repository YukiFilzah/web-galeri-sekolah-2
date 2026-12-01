@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
@if ($banners->count())
    <div id="hero" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach ($banners as $b)
                <div class="carousel-item @if($loop->first) active @endif">
                    <img src="{{ asset('storage/'.$b->image) }}" class="d-block w-100 hero-img" alt="{{ $b->title }}">
                    <div class="carousel-caption"><h2>{{ $b->title }}</h2><p>{{ $b->subtitle }}</p></div>
                </div>
            @endforeach
        </div>
        @if ($banners->count() > 1)
            <button class="carousel-control-prev" data-bs-target="#hero" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
            <button class="carousel-control-next" data-bs-target="#hero" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        @endif
    </div>
@else
    <section class="hero-fallback text-center">
        <div class="container">
            <h1 class="display-5 fw-bold">{{ data_get($S, 'school_name') }}</h1>
            <p class="lead mb-4">{{ data_get($S, 'tagline') }}</p>
            <a href="{{ route('photos') }}" class="btn btn-light btn-lg">Lihat Galeri</a>
        </div>
    </section>
@endif

<div class="container mt-5">
    <p class="lead text-center mx-auto" style="max-width:720px">{{ data_get($S, 'about') }}</p>

    <div class="row text-center g-3 my-4">
        @foreach ($stats as $label => $n)
            <div class="col-6 col-md-3"><div class="border rounded p-3"><div class="stat text-primary">{{ $n }}</div><div class="text-muted">{{ $label }}</div></div></div>
        @endforeach
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3 mt-5">
        <h3 class="mb-0">Foto Kegiatan Terbaru</h3><a href="{{ route('photos') }}">Lihat semua &rarr;</a>
    </div>
    @include('partials.photo-grid', ['photos' => $photos])

    @if ($albums->count())
        <div class="d-flex justify-content-between align-items-center mb-3 mt-5">
            <h3 class="mb-0">Album Kegiatan</h3><a href="{{ route('albums') }}">Lihat semua &rarr;</a>
        </div>
        <div class="row g-3">
            @foreach ($albums as $a)
                <div class="col-6 col-md-3"><a href="{{ route('albums.show', $a) }}" class="text-decoration-none">
                    <div class="card h-100 shadow-sm"><img src="{{ $a->cover_url }}" loading="lazy" class="gallery-img" alt="">
                        <div class="card-body py-2"><div class="fw-semibold">{{ $a->title }}</div><small class="text-muted">{{ $a->photos_count }} foto</small></div></div></a></div>
            @endforeach
        </div>
    @endif

    @if ($newsList->count())
        <div class="d-flex justify-content-between align-items-center mb-3 mt-5">
            <h3 class="mb-0">Berita Terbaru</h3><a href="{{ route('news') }}">Lihat semua &rarr;</a>
        </div>
        <div class="row g-3">
            @foreach ($newsList as $n)
                <div class="col-md-4">@include('partials.news-card', ['n' => $n])</div>
            @endforeach
        </div>
    @endif
</div>
@endsection
