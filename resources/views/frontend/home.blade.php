@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container">
        <h1 class="hero-title">{{ data_get($S, 'school_name', 'Galeri Sekolah') }}</h1>
        @if (data_get($S, 'tagline'))<p class="hero-tag"><span>{{ data_get($S, 'tagline') }}</span></p>@endif
        @if (data_get($S, 'about'))<p class="hero-lead">{{ data_get($S, 'about') }}</p>@endif
        <div class="actions">
            <a href="{{ route('albums', ['tab' => 'foto']) }}" class="btn-ink"><i class="bi bi-images"></i> Lihat semua foto</a>
            <a href="{{ route('profile') }}" class="btn-line">Kenali sekolah kami</a>
        </div>

        @if ($banners->count())
            <div id="hero" class="carousel slide hero-carousel" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach ($banners as $b)
                        <div class="carousel-item @if($loop->first) active @endif">
                            <img src="{{ asset('storage/'.$b->image) }}" class="d-block w-100" alt="{{ $b->title }}">
                            <div class="carousel-caption"><h2>{{ $b->title }}</h2>@if ($b->subtitle)<p>{{ $b->subtitle }}</p>@endif</div>
                        </div>
                    @endforeach
                </div>
                @if ($banners->count() > 1)
                    <button class="carousel-control-prev" data-bs-target="#hero" data-bs-slide="prev" aria-label="Sebelumnya"><span class="carousel-control-prev-icon"></span></button>
                    <button class="carousel-control-next" data-bs-target="#hero" data-bs-slide="next" aria-label="Berikutnya"><span class="carousel-control-next-icon"></span></button>
                @endif
            </div>
        @endif
    </div>

    <div class="strip" aria-label="Foto terbaru">
        <div class="strip-track">
            @forelse ($photos->take(5) as $p)
                <a class="shot" href="{{ route('photos.show', $p) }}" title="{{ $p->title }}">
                    <img src="{{ $p->url }}" alt="{{ $p->title }}"><span>{{ $p->id }}A</span>
                </a>
            @empty
                @for ($i = 1; $i <= 4; $i++)<span class="shot shot-empty"><i class="bi bi-image"></i><span>{{ $i }}A</span></span>@endfor
            @endforelse
        </div>
    </div>
</section>

<div class="container">
    <p class="ledger">
        Sejauh ini tersimpan
        @foreach ($stats as $label => $n)<b>{{ $n }}</b> {{ strtolower($label) }}@if (!$loop->last), @endif @endforeach.
    </p>

    <section class="section">
        <div class="section-head">
            <h2>Foto terbaru</h2>
            <a href="{{ route('albums', ['tab' => 'foto']) }}">Lihat semua foto</a>
        </div>
        @include('partials.photo-grid', ['photos' => $photos])
    </section>

    @if ($mapSrc)
        <section class="section">
            <div class="section-head"><h2>Lokasi sekolah</h2></div>
            @include('partials.map')
        </section>
    @endif

    @if ($albums->count())
        <section class="section">
            <div class="section-head"><h2>Album kegiatan</h2><a href="{{ route('albums') }}">Lihat semua album</a></div>
            <div class="row g-4">
                @foreach ($albums as $a)<div class="col-6 col-md-3">@include('partials.album-card', ['a' => $a])</div>@endforeach
            </div>
        </section>
    @endif

    @if ($newsList->count())
        <section class="section">
            <div class="section-head"><h2>Berita terbaru</h2><a href="{{ route('news') }}">Lihat semua berita</a></div>
            <div class="row g-4">
                @foreach ($newsList as $n)<div class="col-md-4">@include('partials.news-card', ['n' => $n])</div>@endforeach
            </div>
        </section>
    @endif
</div>
@endsection
