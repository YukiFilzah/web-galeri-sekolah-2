@extends('layouts.app')
@section('title', 'Album Kegiatan')
@section('description', 'Album, foto, dan video kegiatan sekolah')

@section('content')
@include('partials.page-head', ['title' => 'Album Kegiatan', 'lead' => 'Foto dan video kegiatan sekolah, dikelompokkan per acara.'])

<div class="container">
    <ul class="nav nav-pills mb-4">
        @foreach (['album' => 'Album', 'foto' => 'Semua foto', 'video' => 'Semua video'] as $k => $label)
            <li class="nav-item"><a class="nav-link @if($tab === $k) active @endif" href="{{ route('albums', ['tab' => $k]) }}">{{ $label }}</a></li>
        @endforeach
    </ul>

    @if ($tab === 'foto')
        <form method="get" class="row g-2 mb-4">
            <input type="hidden" name="tab" value="foto">
            <div class="col-md"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari foto"></div>
            <div class="col-6 col-md-3">
                <select name="kategori" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $c)<option value="{{ $c->slug }}" @selected(request('kategori') === $c->slug)>{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="tahun" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua tahun</option>
                    @foreach ($years as $y)<option value="{{ $y }}" @selected((string) request('tahun') === (string) $y)>{{ $y }}</option>@endforeach
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-primary" aria-label="Cari"><i class="bi bi-search"></i></button></div>
        </form>
        @include('partials.photo-grid', ['photos' => $photos])
        <div class="mt-4">{{ $photos->links() }}</div>

    @elseif ($tab === 'video')
        @include('partials.search', ['placeholder' => 'Cari video'])
        @include('partials.video-grid', ['videos' => $videos])
        <div class="mt-4">{{ $videos->links() }}</div>

    @else
        @include('partials.search', ['placeholder' => 'Cari album'])
        <div class="row g-4">
            @forelse ($albums as $a)
                <div class="col-6 col-md-4 col-lg-3">@include('partials.album-card', ['a' => $a])</div>
            @empty
                <p class="text-muted">Belum ada album. Buat album pertama lewat dashboard admin.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $albums->links() }}</div>
    @endif
</div>
@endsection
