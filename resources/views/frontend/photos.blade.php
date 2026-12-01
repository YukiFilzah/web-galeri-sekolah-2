@extends('layouts.app')
@section('title', 'Galeri Foto')
@section('description', 'Foto kegiatan sekolah')
@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Galeri Foto</h1>
    <form method="get" class="row g-2 mb-4">
        <div class="col-md"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari foto..."></div>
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
        <div class="col-auto"><button class="btn btn-primary"><i class="bi bi-search"></i></button></div>
    </form>
    @include('partials.photo-grid', ['photos' => $photos])
    <div class="mt-4">{{ $photos->links() }}</div>
</div>
@endsection
