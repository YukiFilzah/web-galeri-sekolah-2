@extends('layouts.app')
@section('title', $photo->title)
@section('description', \Illuminate\Support\Str::limit((string) $photo->description, 150))
@section('og')
    <meta property="og:image" content="{{ $photo->url }}">
@endsection

@section('content')
<div class="container mt-5" style="max-width:900px">
    <a href="{{ route('albums', ['tab' => 'foto']) }}" class="small">&larr; Album Kegiatan</a>
    <h1 class="mt-2">{{ $photo->title }}</h1>
    <p class="text-muted">
        @if ($photo->category){{ $photo->category->name }} &middot; @endif
        @if ($photo->album)<a href="{{ route('albums.show', $photo->album) }}">{{ $photo->album->title }}</a> &middot; @endif
        {{ $photo->taken_at?->translatedFormat('d F Y') }}
    </p>

    <a href="{{ $photo->url }}" data-lightbox="{{ $photo->url }}" data-caption="{{ $photo->title }}">
        <img src="{{ $photo->url }}" class="img-fluid rounded w-100" alt="{{ $photo->title }}">
    </a>
    @if ($photo->description)<p class="mt-3">{{ $photo->description }}</p>@endif

    <div class="d-flex gap-2 my-3">
        <button type="button" class="like-btn btn btn-outline-danger @if($liked) active @endif" data-url="{{ route('photos.like', $photo) }}">
            <i class="bi {{ $liked ? 'bi-heart-fill' : 'bi-heart' }}"></i> Suka <span class="count">{{ $photo->likes_count }}</span>
        </button>
        <a href="#komentar" class="btn btn-outline-secondary"><i class="bi bi-chat"></i> Komentar {{ $photo->comments_count }}</a>
        @if ($photo->allow_download)<a href="{{ route('photos.download', $photo) }}" class="btn btn-outline-primary"><i class="bi bi-download"></i> Unduh</a>@endif
    </div>

    <section id="komentar" class="mt-4">
        <h4>Komentar ({{ $photo->comments_count }})</h4>

        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

        <form method="post" action="{{ route('photos.comment', $photo) }}" class="card card-body mb-4">
            @csrf
            <div class="mb-2">
                <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nama kamu" maxlength="60" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-2">
                <textarea name="body" rows="3" class="form-control @error('body') is-invalid @enderror" placeholder="Tulis komentar..." maxlength="500" required>{{ old('body') }}</textarea>
                @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <input type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
            <div><button class="btn btn-primary"><i class="bi bi-send"></i> Kirim komentar</button></div>
        </form>

        @forelse ($comments as $c)
            <div class="border-bottom py-3">
                <div class="fw-semibold">{{ $c->name }} <small class="text-muted fw-normal">&middot; {{ $c->created_at->diffForHumans() }}</small></div>
                <div style="white-space:pre-line">{{ $c->body }}</div>
            </div>
        @empty
            <p class="text-muted">Belum ada komentar. Jadilah yang pertama!</p>
        @endforelse
        <div class="mt-3">{{ $comments->fragment('komentar')->links() }}</div>
    </section>
</div>
@endsection
