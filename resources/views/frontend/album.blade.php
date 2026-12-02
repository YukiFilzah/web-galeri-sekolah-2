@extends('layouts.app')
@section('title', $album->title)
@section('description', \Illuminate\Support\Str::limit((string) $album->description, 150))

@section('content')
@include('partials.page-head', [
    'title' => $album->title,
    'lead' => trim(($album->event_date ? $album->event_date->translatedFormat('d F Y').'. ' : '').(string) $album->description),
])

<div class="container">
    <a href="{{ route('albums') }}" class="d-inline-block mb-4"><i class="bi bi-arrow-left"></i> Semua album</a>

    <section>
        <div class="section-head"><h2>Foto</h2></div>
        @include('partials.photo-grid', ['photos' => $photos])
        <div class="mt-4">{{ $photos->links() }}</div>
    </section>

    @if ($videos->count())
        <section class="section">
            <div class="section-head"><h2>Video</h2></div>
            @include('partials.video-grid', ['videos' => $videos])
        </section>
    @endif
</div>
@endsection
