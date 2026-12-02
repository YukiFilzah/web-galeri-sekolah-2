@extends('layouts.app')
@section('title', 'Berita & Kegiatan')

@section('content')
@include('partials.page-head', ['title' => 'Berita dan Kegiatan', 'lead' => 'Kabar terbaru dari lingkungan sekolah.'])

<div class="container">
    @include('partials.search', ['placeholder' => 'Cari berita'])
    <div class="row g-4">
        @forelse ($items as $n)<div class="col-md-6 col-lg-4">@include('partials.news-card', ['n' => $n])</div>
        @empty <p class="text-muted">Belum ada berita.</p>@endforelse
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection
