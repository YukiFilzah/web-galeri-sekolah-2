@extends('layouts.app')
@section('title', 'Profil Sekolah')
@section('description', 'Profil, visi misi, fasilitas, dan kontak sekolah')

@section('content')
@php
    $lines = fn ($k) => collect(preg_split('/\r\n|\r|\n/', (string) data_get($S, $k)))
        ->map(fn ($l) => trim(preg_replace('/^\s*(\d+[\.\)]|[-•*])\s*/u', '', $l)))->filter()->values();
@endphp

@include('partials.page-head', ['title' => 'Profil Sekolah', 'lead' => data_get($S, 'tagline')])

<div class="container">
    <div class="row g-5">
        <aside class="col-lg-3 d-none d-lg-block">
            <nav class="toc" aria-label="Isi halaman">
                @if (data_get($S, 'about'))<a href="#tentang">Tentang sekolah</a>@endif
                @if (data_get($S, 'history'))<a href="#sejarah">Sejarah</a>@endif
                @if (data_get($S, 'vision') || data_get($S, 'mission'))<a href="#visi-misi">Visi dan misi</a>@endif
                @if (data_get($S, 'facilities'))<a href="#fasilitas">Fasilitas</a>@endif
                <a href="#kontak">Kontak dan lokasi</a>
            </nav>
        </aside>

        <div class="col-lg-9">
            @if (data_get($S, 'about'))
                <section id="tentang" class="doc-sec"><h2>Tentang sekolah</h2><p class="fs-5">{{ data_get($S, 'about') }}</p></section>
            @endif

            @if (data_get($S, 'history'))
                <section id="sejarah" class="doc-sec"><h2>Sejarah</h2><p style="white-space:pre-line">{{ data_get($S, 'history') }}</p></section>
            @endif

            @if (data_get($S, 'vision') || data_get($S, 'mission'))
                <section id="visi-misi" class="doc-sec">
                    @if (data_get($S, 'vision'))
                        <h2>Visi</h2>
                        <p class="vision mb-5">{{ data_get($S, 'vision') }}</p>
                    @endif
                    @if ($lines('mission')->count())
                        <h2>Misi</h2>
                        <ol class="mission-list">
                            @foreach ($lines('mission') as $m)<li><span>{{ $m }}</span></li>@endforeach
                        </ol>
                    @endif
                </section>
            @endif

            @if ($lines('facilities')->count())
                <section id="fasilitas" class="doc-sec">
                    <h2>Fasilitas</h2>
                    <ul class="facility-list">
                        @foreach ($lines('facilities') as $f)<li><i class="bi bi-check2-square"></i>{{ $f }}</li>@endforeach
                    </ul>
                </section>
            @endif

            <section id="kontak" class="doc-sec">
                <h2>Kontak dan lokasi</h2>
                <div class="contact-block">
                    <ul>
                        @if (data_get($S, 'address'))<li><i class="bi bi-geo-alt-fill"></i><span>{{ data_get($S, 'address') }}</span></li>@endif
                        @if (data_get($S, 'phone'))<li><i class="bi bi-telephone-fill"></i><span>{{ data_get($S, 'phone') }}</span></li>@endif
                        @if (data_get($S, 'email'))<li><i class="bi bi-envelope-fill"></i><a href="mailto:{{ data_get($S, 'email') }}">{{ data_get($S, 'email') }}</a></li>@endif
                    </ul>
                </div>
                @include('partials.map')
            </section>
        </div>
    </div>
</div>
@endsection
