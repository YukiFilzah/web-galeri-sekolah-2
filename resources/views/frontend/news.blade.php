@extends('layouts.app')
@section('title', 'Berita & Kegiatan')
@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Berita &amp; Kegiatan</h1>
    @include('partials.search', ['placeholder' => 'Cari berita...'])
    <div class="row g-4">
        @forelse ($items as $n)<div class="col-md-6 col-lg-4">@include('partials.news-card', ['n' => $n])</div>
        @empty <p class="text-muted">Belum ada berita.</p>@endforelse
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection
