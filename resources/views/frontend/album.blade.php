@extends('layouts.app')
@section('title', $album->title)
@section('description', \Illuminate\Support\Str::limit((string) $album->description, 150))
@section('content')
<div class="container mt-5">
    <a href="{{ route('albums') }}" class="small">&larr; Semua album</a>
    <h1 class="mt-2">{{ $album->title }}</h1>
    <p class="text-muted">{{ $album->event_date?->translatedFormat('d F Y') }}</p>
    @if ($album->description)<p>{{ $album->description }}</p>@endif
    @include('partials.photo-grid', ['photos' => $photos])
    <div class="mt-4">{{ $photos->links() }}</div>
</div>
@endsection
