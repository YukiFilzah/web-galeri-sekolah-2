@extends('layouts.app')
@section('title', $news->title)
@section('description', \Illuminate\Support\Str::limit(strip_tags($news->body), 150))
@section('og')
    @if ($news->image_url)<meta property="og:image" content="{{ $news->image_url }}">@endif
@endsection
@section('content')
<div class="container mt-5">
    <div class="row g-5">
        <article class="col-lg-8">
            <h1>{{ $news->title }}</h1>
            <p class="text-muted">{{ $news->published_at?->translatedFormat('d F Y') }}</p>
            @if ($news->image_url)<img src="{{ $news->image_url }}" class="img-fluid rounded mb-4" alt="{{ $news->title }}">@endif
            <div style="white-space:pre-line">{{ $news->body }}</div>
        </article>
        <aside class="col-lg-4">
            <h5>Berita lainnya</h5>
            <ul class="list-unstyled">
                @foreach ($others as $o)<li class="mb-2"><a href="{{ route('news.show', $o) }}">{{ $o->title }}</a></li>@endforeach
            </ul>
        </aside>
    </div>
</div>
@endsection
